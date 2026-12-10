<?php

namespace Tests\Unit;

use App\Mail\RegistrationTemplateMail;
use App\Models\Registration;
use Tests\TestCase;

class RegistrationConfirmationMailTest extends TestCase
{
    public function test_bank_transfer_template_renders_details(): void
    {
        $registration = new Registration([
            'guest_code' => 'VSIR27-R0001',
            'title' => 'BS.',
            'fullname' => 'Nguyen Van A',
            'affiliation' => 'BV Cho Ray',
            'email' => 'test@example.com',
            'conference_fees' => '["physician"]',
            'base_fee' => 3000000,
            'gala_fee_amount' => 0,
            'transaction_fee' => 0,
            'total' => 1000000,
            'payment_method' => 'bank-transfer',
            'status' => 'pending',
            'is_international' => false,
        ]);

        $html = (new RegistrationTemplateMail(
            $registration,
            'bank_transfer',
            'Test subject',
        ))->render();

        $this->assertStringContainsString('VSIR27-R0001', $html);
        $this->assertStringContainsString('Nguyen Van A', $html);
        $this->assertStringContainsString('8528051414755', $html);
        $this->assertStringContainsString('info@vsir.vn', $html);

        $envelope = (new RegistrationTemplateMail(
            $registration,
            'bank_transfer',
            'Test subject',
        ))->envelope();

        $cc = collect($envelope->cc)->map(fn ($address) => $address->address)->all();
        $bcc = collect($envelope->bcc)->map(fn ($address) => $address->address)->all();

        $this->assertContains('dh.qt2@hoabinh-group.com', $cc);
        $this->assertContains('minhphamquang028@gmail.com', $bcc);
    }

    public function test_online_payment_template_includes_payment_link(): void
    {
        $registration = new Registration([
            'guest_code' => 'VSIR27-R0002',
            'title' => 'TS.',
            'fullname' => 'Tran Thi B',
            'affiliation' => 'BV A',
            'email' => 'onepay@example.com',
            'conference_fees' => '["physician"]',
            'base_fee' => 3000000,
            'gala_fee_amount' => 0,
            'transaction_fee' => 60000,
            'total' => 1060000,
            'payment_method' => 'onepay',
            'status' => 'pending',
            'is_international' => false,
        ]);

        $html = (new RegistrationTemplateMail(
            $registration,
            'online_payment',
            'Test subject',
            'https://onepay.test/pay',
        ))->render();

        $this->assertStringContainsString('https://onepay.test/pay', $html);
        $this->assertStringContainsString('Thanh toán OnePay', $html);
    }
}
