<?php

namespace App\Models;

use App\Traits\HasCompany;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * App\Models\CustomFieldGroup
 *
 * @property int $id
 * @property string $name
 * @property string|null $model
 * @method static \Illuminate\Database\Eloquent\Builder|CustomFieldGroup newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CustomFieldGroup newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CustomFieldGroup query()
 * @method static \Illuminate\Database\Eloquent\Builder|CustomFieldGroup whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CustomFieldGroup whereModel($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CustomFieldGroup whereName($value)
 * @property int|null $company_id
 * @property-read \App\Models\Company|null $company
 * @method static \Illuminate\Database\Eloquent\Builder|CustomFieldGroup whereCompanyId($value)
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\CustomField[] $customField
 * @property-read int|null $custom_field_count
 * @mixin \Eloquent
 */
class CustomFieldGroup extends BaseModel
{

    use HasCompany;

    public $timestamps = false;

    public static function getAllFields(): array
    {
        $models = [
            ['name' => 'Client', 'class' => ClientDetails::class],
            ['name' => 'Employee', 'class' => EmployeeDetails::class],
            ['name' => 'Project', 'class' => Project::class],
            ['name' => 'Invoice', 'class' => Invoice::class],
            ['name' => 'Estimate', 'class' => Estimate::class],
            ['name' => 'Task', 'class' => Task::class],
            ['name' => 'Expense', 'class' => Expense::class],
            ['name' => 'Lead', 'class' => Lead::class],
            ['name' => 'Deal', 'class' => Deal::class],
            ['name' => 'Product', 'class' => Product::class],
            ['name' => 'Ticket', 'class' => Ticket::class],
            ['name' => 'Time Log', 'class' => ProjectTimeLog::class],
            ['name' => 'Contract', 'class' => Contract::class],
        ];

        return array_values(array_map(
            static fn ($field) => [
                'name' => $field['name'],
                'model' => $field['class']::CUSTOM_FIELD_MODEL,
            ],
            array_filter($models, static fn ($field) => class_exists($field['class']))
        ));
    }

    public function customField(): HasMany
    {
        return $this->HasMany(CustomField::class);
    }

    public static function customFieldsDataMerge($model)
    {
        $customFields = CustomField::exportCustomFields($model);

        $customFieldsDataMerge = [];

        foreach ($customFields as $customField) {
            $customFieldsData = [
                $customField->name => [
                    'data' => $customField->name,
                    'name' => $customField->name,
                    'title' => str($customField->label)->__toString(),
                    'visible' => $customField['visible'],
                    'orderable' => false,
                ]
            ];

            $customFieldsDataMerge = array_merge($customFieldsDataMerge, $customFieldsData);
        }

        return $customFieldsDataMerge;
    }

    /**
     * Get the custom field group's name.
     */
    protected function fields(): Attribute
    {
        return Attribute::make(
            get: function () {
                return $this->customField->map(function ($item) {
                    if (in_array($item->type, ['select', 'radio'])) {
                        $item->values = json_decode($item->values);

                        return $item;
                    }

                    return $item;
                });
            },
        );
    }

}
