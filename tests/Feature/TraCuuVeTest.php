<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class TraCuuVeTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        if (! Schema::hasTable('tickets')) {
            Schema::create('tickets', function (Blueprint $table) {
                $table->increments('id');
                $table->string('ticket_code', 50);
                $table->string('customer_name', 100);
                $table->string('customer_email', 100);
                $table->string('customer_phone', 20);
                $table->string('movie_title', 255);
                $table->text('movie_poster')->nullable();
                $table->string('cinema_name', 255);
                $table->string('hall_name', 100)->nullable();
                $table->string('showtime', 100)->nullable();
                $table->string('seats', 255)->nullable();
                $table->string('format', 50)->nullable();
                $table->text('combos')->nullable();
                $table->string('total_amount', 50)->nullable();
                $table->string('payment_method', 50)->nullable();
                $table->timestamp('created_at')->useCurrent();
            });
        }

        DB::table('tickets')->insert([
            [
                'ticket_code' => 'CGO-398065',
                'customer_name' => 'Nguyễn Đình An',
                'customer_email' => 'dinhan33316@gmail.com',
                'customer_phone' => '0901 234 567',
                'movie_title' => 'Deadpool & Wolverine',
                'movie_poster' => 'https://example.com/poster.jpg',
                'cinema_name' => 'CINEGO Landmark 81 IMAX',
                'hall_name' => 'Phòng Chiếu 01',
                'showtime' => '16:45 • 14/11/2026',
                'seats' => 'E6, E7',
                'format' => '2D Phụ đề',
                'combos' => 'Không có',
                'total_amount' => '493.000 đ',
                'payment_method' => 'Ví điện tử',
            ],
            [
                'ticket_code' => 'CGO-999999',
                'customer_name' => 'Trần Minh',
                'customer_email' => 'tranminh@example.com',
                'customer_phone' => '0988 777 666',
                'movie_title' => 'Inside Out 2',
                'movie_poster' => 'https://example.com/poster2.jpg',
                'cinema_name' => 'CINEGO Vincom Đồng Khởi',
                'hall_name' => 'Phòng Chiếu 02',
                'showtime' => '19:00 • 15/11/2026',
                'seats' => 'A1',
                'format' => '2D Phụ đề',
                'combos' => 'Không có',
                'total_amount' => '95.000 đ',
                'payment_method' => 'Momo',
            ],
        ]);
    }

    public function test_tra_cuu_bang_email(): void
    {
        $response = $this->getJson('/api?action=lookup_tickets&keyword=dinhan33316@gmail.com');

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('count', 1)
            ->assertJsonPath('tickets.0.ticket_code', 'CGO-398065');

        $responseUpper = $this->getJson('/api?action=lookup_tickets&keyword='.urlencode(' DINHAN33316@GMAIL.COM '));
        $responseUpper->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('count', 1)
            ->assertJsonPath('tickets.0.ticket_code', 'CGO-398065');
    }

    public function test_tra_cuu_bang_so_dien_thoai(): void
    {
        foreach (['0901 234 567', '0901234567', '+84901234567'] as $phone) {
            $response = $this->getJson('/api?action=lookup_tickets&keyword='.urlencode($phone));

            $response->assertStatus(200)
                ->assertJsonPath('success', true)
                ->assertJsonPath('count', 1)
                ->assertJsonPath('tickets.0.ticket_code', 'CGO-398065');
        }
    }

    public function test_tra_cuu_bang_ma_ve(): void
    {
        $response = $this->getJson('/api?action=lookup_tickets&keyword=CGO-398065');

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('count', 1)
            ->assertJsonPath('tickets.0.customer_email', 'dinhan33316@gmail.com');
    }

    public function test_tra_cuu_email_khong_ton_tai(): void
    {
        $response = $this->getJson('/api?action=lookup_tickets&keyword=khongtontai@example.com');

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('count', 0)
            ->assertJsonCount(0, 'tickets');
    }
}
