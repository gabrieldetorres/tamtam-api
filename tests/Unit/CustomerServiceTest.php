<?php

namespace Tests\Unit;

use App\Models\Customer;
use App\Repositories\AuditLogRepository;
use App\Repositories\CustomerRepository;
use App\Services\CustomerService;
use Mockery;
use Mockery\MockInterface;
use Tests\TestCase;

class CustomerServiceTest extends TestCase
{
    private MockInterface $customers;
    private MockInterface $audit;
    private CustomerService $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->customers = Mockery::mock(CustomerRepository::class);
        $this->audit = Mockery::mock(AuditLogRepository::class);
        $this->service = new CustomerService($this->customers, $this->audit);
    }

    public function test_archiving_a_customer_logs_their_name_in_the_audit_log(): void
    {
        $customer = (new Customer)->forceFill([
            'id' => 'c-1',
            'name' => 'Juan Dela Cruz',
            'contact' => '09171234567',
        ]);

        $this->customers->shouldReceive('findActive')->once()->with('c-1')->andReturn($customer);
        $this->customers->shouldReceive('archive')->once()->with($customer);
        $this->audit->shouldReceive('record')->once()->with('customer archived', 'Juan Dela Cruz', 'user-1');

        $this->service->archive('c-1', 'user-1');
        $this->addToAssertionCount(1);
    }
}
