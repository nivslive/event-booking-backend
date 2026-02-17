<?php

namespace Tests\Unit;

use App\Services\PaymentService;
use PHPUnit\Framework\TestCase;

class PaymentServiceTest extends TestCase
{
    public function test_process_payment_success(): void
    {
        $service = new PaymentService();
        $result = $service->process(100);

        $this->assertTrue($result->success);
        $this->assertNotNull($result->transaction_id);
    }

    public function test_process_payment_failure_invalid_amount(): void
    {
        $service = new PaymentService();
        $result = $service->process(-10);

        $this->assertFalse($result->success);
        $this->assertNull($result->transaction_id);
    }
}
