<?php

namespace App\Services;

use App\Models\PaqueteWeb;
use App\Models\PromoMes;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;

class WebPacksContentService
{
    /** Carpeta (dentro de resources/) con las promos estáticas: {locale}.json */
    private const PROMOS_PATH = 'cms/webPaks/promos';

    /** Formato de fecha legible por idioma. */
    private const FORMATO_FECHA = [
        'es' => 'j \d\e F \d\e Y',   // 26 de agosto de 2026
        'en' => 'F j, Y',            // August 26, 2026
    ];

    /**
     * Devuelve la lista de paquetes (JSON estático) con la data dinámica:
     * id_pqt, precio_pqt y promo vigente (textos de promos/{locale}.json + datos de BD).
     *
     * Solo se incluyen los paquetes activos en BD (tbl_active = true). Un paquete
     * desactivado, o que no exista en la BD, no se toma del JSON estático.
     */
    public function buildPaquetes(array $paquetes, string $locale): array
    {
        if ($paquetes === []) {
            return [];
        }

        $ids = $this->idsPaquetes($paquetes);
        $precios = $this->precios($ids);                        // solo paquetes activos
        $promos = $this->promosVigentes($precios->keys());      // solo de paquetes activos
        $promoTexts = $this->promoTexts($locale);

        // Se descartan los nodos del JSON cuyo paquete no está activo en BD
        $paquetes = array_values(array_filter(
            $paquetes,
            fn(array $p) => ($id = $this->idPqt($p)) !== null && $precios->has($id)
        ));

        return array_map(
            function (array $paquete) use ($precios, $promos, $promoTexts, $locale) {
                $idPqt = $this->idPqt($paquete);
                $db = $precios->get($idPqt);
                $precio = (float) $db->precio_pqt;
                $paquete['id_pqt'] = $idPqt;
                $paquete['precio_pqt'] = $precio;
                $paquete['nombre_pqt'] = $db->nombre_pqt;

                // Todas las promociones vigentes del paquete (0, 1 o varias), de mayor a menor descuento
                $paquete['promo'] = ($promos->get($idPqt) ?? collect())
                    ->sortByDesc('descuento_promo')
                    ->map(fn(PromoMes $promo) => $this->buildPromo(
                        $promo,
                        $precio,
                        $nombre_pqt = $db->nombre_pqt,
                        $promoTexts->get($this->promoKey($promo->id_promo, $promo->id_pqt), []),
                        $locale
                    ))
                    ->values()
                    ->all();

                return $paquete;
            },
            $paquetes
        );
    }

    /** Textos estáticos (con placeholders rellenados) + datos dinámicos de tbl_promo_mes. */
    private function buildPromo(PromoMes $promo, ?float $precio, string $nombre_pqt, array $estatico, string $locale): array
    {
        $porcentaje = (string) $promo->descuento_promo;

        $reemplazos = [
            '<PORCENTAGE>' => $porcentaje,   // tal como está escrito en el JSON
            '<PORCENTAJE>' => $porcentaje,   // por si luego se corrige el nombre
            '<FECHA_INICIO_PROMO>' => $this->formatFecha($promo->fecha_inicio_promo, $locale),
            '<FECHA_FIN_PROMO>' => $this->formatFecha($promo->fecha_fin_promo, $locale),
            '<NOMBRE_PQT>' => $nombre_pqt,
        ];

        return array_merge($this->fillPlaceholders($estatico, $reemplazos), [
            'id_promo' => $promo->id_promo,
            'descuento_promo' => $promo->descuento_promo,
            'fecha_inicio_promo' => $promo->fecha_inicio_promo->toIso8601String(),
            'fecha_fin_promo' => $promo->fecha_fin_promo->toIso8601String(),
            'precio_promo' => $precio !== null
                ? round($precio * (100 - $promo->descuento_promo) / 100, 2)
                : null,
        ]);
    }

    /** ids de paquete (id_pqt) de la lista estática. */
    private function idsPaquetes(array $paquetes): Collection
    {
        return collect($paquetes)
            ->map(fn(array $p) => $this->idPqt($p))
            ->filter()
            ->unique()
            ->values();
    }

    /** Paquetes ACTIVOS de la BD (precio), indexados por id_pqt. */
    private function precios(Collection $ids): Collection
    {
        return PaqueteWeb::activos()->whereIn('id_pqt', $ids)->get()->keyBy('id_pqt');
    }

    /** Promociones vigentes de la BD agrupadas por id_pqt. */
    private function promosVigentes(Collection $ids): Collection
    {
        $ahora = now();

        return PromoMes::whereIn('id_pqt', $ids)
            ->where('fecha_inicio_promo', '<=', $ahora)
            ->where('fecha_fin_promo', '>=', $ahora)
            ->get()
            ->groupBy('id_pqt');
    }

    /** Promos estáticas del idioma, indexadas por idPromo. */
    private function promoTexts(string $locale): Collection
    {
        // Protección: el locale se usa para armar la ruta del archivo.
        if (!preg_match('/^[a-z]{2}([_-][A-Za-z]{2})?$/', $locale)) {
            return collect();
        }

        return collect($this->readJson(self::PROMOS_PATH . "/{$locale}.json"))
            ->keyBy(fn(array $p) => $this->promoKey($p['id_promo'] ?? '', $p['id_pqt'] ?? ''));
    }

    /** Clave para relacionar una promo estática (JSON) con una de la BD. */
    private function promoKey(string|int $idPromo, string|int $idPqt): string
    {
        return mb_strtolower(trim((string) $idPromo)) . '|' . (int) $idPqt;
    }

    /** Reemplaza placeholders en todos los textos (también dentro de arreglos, como "terms"). */
    private function fillPlaceholders(mixed $valor, array $reemplazos): mixed
    {
        if (is_array($valor)) {
            return array_map(fn($v) => $this->fillPlaceholders($v, $reemplazos), $valor);
        }

        return is_string($valor) ? strtr($valor, $reemplazos) : $valor;
    }

    private function formatFecha(CarbonInterface $fecha, string $locale): string
    {
        $formato = self::FORMATO_FECHA[strtolower(substr($locale, 0, 2))] ?? self::FORMATO_FECHA['es'];

        return $fecha->copy()->locale($locale)->translatedFormat($formato);
    }

    /** Toma el id_pqt del parámetro "p" de url_btn (ej. "/contacto?p=3" => 3). */
    private function idPqt(array $paquete): ?int
    {
        return isset($paquete['id_pqt']) && is_numeric($paquete['id_pqt'])
            ? (int) $paquete['id_pqt']
            : null;
    }

    /** Lee un JSON de resources/. Si el archivo no existe devuelve un arreglo vacío. */
    private function readJson(string $relativePath): array
    {
        $path = resource_path($relativePath);

        if (!File::exists($path)) {
            return [];
        }

        return json_decode(File::get($path), true, 512, JSON_THROW_ON_ERROR);
    }
}