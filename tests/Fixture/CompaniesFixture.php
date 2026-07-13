<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * CompaniesFixture
 */
class CompaniesFixture extends TestFixture
{
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'id' => 1,
                'company_name' => 'Lorem ipsum dolor sit amet',
                'company_address' => 'Lorem ipsum dolor sit amet',
                'created_at' => 1781711855,
                'modified_at' => 1781711855,
            ],
        ];
        parent::init();
    }
}
