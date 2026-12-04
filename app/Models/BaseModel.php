<?php

namespace App\Models;

use Carbon\Carbon;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * App\Models\BaseModel
 *
 * @property-read mixed $icon
 * @method static \Illuminate\Database\Eloquent\Builder|BaseModel newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|BaseModel newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|BaseModel query()
 * @mixin \Eloquent
 */
class BaseModel extends Model
{

    protected $default = ['id'];
    protected $filterable = ['id'];
    protected $hidden = ['created_at', 'updated_at', 'pivot'];
    protected $guarded = [];
    protected $dates = [];
    protected $relationAttributes = [];
    protected $raw = [];

    public static function getTableName()
    {
        return (new static())->getTable();
    }

    public static function getDateFields()
    {
        return (new static())->dates;
    }

    public static function getAppendFields()
    {
        return (new static())->getAppends();
    }

    public static function getDefaultFields()
    {
        return (new static())->default;
    }

    public static function getRelationKeyFields()
    {
        return (new static())->relationKeys ?? null;
    }

    public static function getFilterableFields()
    {
        return (new static())->filterable;
    }

    public static function relationExists($relation): bool
    {
        $relationCase = config('api.relation_case', 'snakecase');
        $model = new static();

        return method_exists($model, $relation)
            || ($relationCase === 'camelcase' && method_exists($model, Str::camel($relation)));
    }

    public static function options($items, $group = null, $columnName = null): string
    {
        $options = '<option value="">--</option>';

        foreach ($items as $item) {

            $name = is_null($columnName) ? $item->name : $item->{$columnName};

            $selected = (!is_null($group) && ($item->id == $group->id)) ? 'selected' : '';

            $options .= '<option ' . $selected . ' value="' . $item->id . '"> ' . ($name) . ' </option>';
        }

        return $options;
    }

    public static function clickAbleLink($route, $title, $other = null)
    {
        return '<div class="media align-items-center">
                        <div class="media-body">
                    <h5 class="mb-0 f-13 text-darkest-grey"><a href="' . $route . '" class="openRightModal">' . $title . '</a></h5>
                    <p class="mb-0">' . $other . '</p>
                    </div>
                  </div>';
    }

    // Added this for $dates
    public function getDates()
    {
        if (!$this->usesTimestamps()) {
            return $this->dates;
        }

        $defaults = [
            $this->getCreatedAtColumn(),
            $this->getUpdatedAtColumn(),
        ];

        return array_unique(array_merge($this->dates, $defaults));
    }

    protected function serializeDate(DateTimeInterface $date): string
    {
        return $date->format('c');
    }

    protected function asDateTime($value)
    {
        if (is_numeric($value)) {
            return Carbon::createFromTimestamp($value);
        }

        return parent::asDateTime($value);
    }

}
