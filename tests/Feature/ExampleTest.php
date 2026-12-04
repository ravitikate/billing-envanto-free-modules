<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use ZipArchive;
use Tests\TestCase;

class ExampleTest extends TestCase
{

    /**
     * A basic test example.
     *
     * @return void
     */
    public function testBasicTest()
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_module_package_includes_declared_dependencies(): void
    {
        if (!class_exists(ZipArchive::class)) {
            $this->markTestSkipped('The PHP ZIP extension is not installed.');
        }

        $relativePath = 'storage/framework/testing/modules-package-test.zip';
        $absolutePath = base_path($relativePath);
        @unlink($absolutePath);

        try {
            $this->artisan('modules:package', [
                'modules' => ['Clients'],
                '--output' => $relativePath,
            ])->assertSuccessful();

            $archive = new ZipArchive();
            $this->assertTrue($archive->open($absolutePath));

            $manifest = json_decode($archive->getFromName('module-package.json'), true);

            $this->assertSame(['Clients'], $manifest['selectedModules']);
            $this->assertEqualsCanonicalizing(
                ['Clients', 'Contracts', 'Employees', 'Products', 'Projects', 'Purchase', 'RolesPermissions'],
                $manifest['includedModules']
            );
            $this->assertNotFalse($archive->locateName('Modules/Projects/module.json'));
            $this->assertNotFalse($archive->locateName('Modules/Purchase/module.json'));
            $this->assertNotFalse($archive->locateName('Modules/Contracts/module.json'));
            $this->assertNotFalse($archive->locateName('Modules/Products/module.json'));
            $this->assertNotFalse($archive->locateName('Modules/RolesPermissions/module.json'));
            $archive->close();
        } finally {
            @unlink($absolutePath);
        }
    }

}
