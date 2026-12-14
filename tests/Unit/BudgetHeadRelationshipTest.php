<?php

namespace Tests\Unit;

use App\Models\BudgetHead;
use App\Models\Task;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Tests\TestCase;

class BudgetHeadRelationshipTest extends TestCase
{
    public function test_sub_project_relationship_targets_tasks_table(): void
    {
        $relation = (new BudgetHead())->subProject();

        $this->assertInstanceOf(BelongsTo::class, $relation);
        $this->assertInstanceOf(Task::class, $relation->getRelated());
        $this->assertSame('sub_project_id', $relation->getForeignKeyName());
    }
}
