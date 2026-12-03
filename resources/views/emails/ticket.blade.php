<x-mail::message>
# Xác Nhận Đặt Vé Thành Công - CINEGO

Xin chào **{{ $ticket['customerName'] ?? 'Quý Khách' }}**,

Cảm ơn bạn đã đặt vé xem phim tại **CINEGO Cinema Vietnam**. Dưới đây là thông tin vé điện tử của bạn:

<x-mail::panel>
- **Mã vé:** {{ $ticket['ticketCode'] ?? '' }}
- **Phim:** {{ $ticket['movieTitle'] ?? '' }} ({{ $ticket['format'] ?? '2D Phụ đề' }})
- **Rạp chiếu:** {{ $ticket['cinemaName'] ?? '' }} - {{ $ticket['hallName'] ?? 'Phòng Chiếu 01' }}
- **Suất chiếu:** {{ $ticket['showtime'] ?? '' }}
- **Ghế đã chọn:** {{ $ticket['seats'] ?? '' }}
- **Bắp nước:** {{ $ticket['combos'] ?? 'Không có' }}
- **Phương thức:** {{ $ticket['paymentMethod'] ?? '' }}
- **Tổng thanh toán:** {{ $ticket['totalAmount'] ?? '' }}
</x-mail::panel>

Vui lòng xuất trình mã vé **{{ $ticket['ticketCode'] ?? '' }}** hoặc quét mã QR tại cổng soát vé trước giờ chiếu 10–15 phút.

<p style="text-align: center;">
<img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&margin=10&data={{ urlencode('CINEGO-TICKET-' . ($ticket['ticketCode'] ?? '')) }}" alt="QR Code {{ $ticket['ticketCode'] ?? '' }}" width="180" height="180" />
</p>

Trân trọng,<br>
{{ config('app.name') }}
</x-mail::message>
