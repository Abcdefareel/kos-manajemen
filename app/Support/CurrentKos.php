<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class CurrentKos
{
    public static function id(): int
    {
        $id = request()->attributes->get('currentKosId');
        abort_unless(is_int($id), 403, 'Kos aktif belum dipilih.');

        return $id;
    }

    public static function query(Builder $query): Builder
    {
        return $query->where('kos_id', self::id());
    }

    public static function ensure(Model $model): void
    {
        abort_unless((int) $model->getAttribute('kos_id') === self::id(), 404);
    }
}
