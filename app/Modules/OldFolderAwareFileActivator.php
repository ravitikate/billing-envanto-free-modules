<?php

namespace App\Modules;

use Nwidart\Modules\Activators\FileActivator;
use Nwidart\Modules\Module;

class OldFolderAwareFileActivator extends FileActivator
{
    public function hasStatus(Module $module, bool $status): bool
    {
        if (str_ends_with(strtolower(basename($module->getPath())), '_old')) {
            return $status === false;
        }

        return parent::hasStatus($module, $status);
    }
}
