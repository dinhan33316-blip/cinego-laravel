<?php

namespace Tests\Feature;

use App\Mail\TicketMail;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class TicketMailTest extends TestCase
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
    }

    public function test_send_ticket_dispatches_confirmation_email_to_customer(): void
    {
        Mail::fake();

        $response = $this->postJson('/send-ticket', [
            'ticketCode' => 'CGO-777888',
            'customerName' => 'Nguyễn Đình An',
            'customerEmail' => 'dinhan33316@gmail.com',
            'customerPhone' => '0901 234 567',
            'movieTitle' => 'Deadpool & Wolverine',
            'cinemaName' => 'CINEGO Landmark 81 IMAX',
            'hallName' => 'Phòng Chiếu 01',
            'showtime' => '19:30 • 28/11/2026',
            'seats' => 'E5, E6',
            'format' => 'IMAX 3D',
            'combos' => 'Combo Couple x 1',
            'totalAmount' => '450.000 đ',
            'paymentMethod' => 'Ví MoMo',
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('ticketCode', 'CGO-777888')
            ->assertJsonPath('recipient', 'dinhan33316@gmail.com');

        Mail::assertSent(TicketMail::class, function (TicketMail $mail) {
            return $mail->hasTo('dinhan33316@gmail.com');
        });

        $this->assertSame(1, DB::table('tickets')->where('ticket_code', 'CGO-777888')->count());
    }
}
