<?php

namespace Tests\Unit;

use App\Models\BaseModel;
use PHPUnit\Framework\TestCase;

class BaseModelTest extends TestCase
{
    public function test_it_preserves_mass_assignment_and_hides_default_timestamp_fields(): void
    {
        $model = new class extends BaseModel {
            protected $table = 'test_models';
        };

        $model->fill(['name' => 'Vertscend']);
        $model->setRawAttributes([
            'id' => 1,
            'name' => 'Vertscend',
            'created_at' => '2026-12-04 10:00:00',
            'updated_at' => '2026-12-04 10:00:00',
        ]);

        $this->assertSame('Vertscend', $model->name);
        $this->assertSame(['id', 'name'], array_keys($model->toArray()));
    }
}
