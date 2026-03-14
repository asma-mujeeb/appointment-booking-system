<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>New Booking – BookEase</title>
<style>
  body { font-family: 'Segoe UI', Arial, sans-serif; background: #f0f4f8; margin: 0; padding: 0; }
  .wrapper { max-width: 600px; margin: 40px auto; background: white; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 24px rgba(0,0,0,0.08); }
  .header { background: linear-gradient(135deg, #0d2137 0%, #1abc9c 100%); padding: 40px 40px 32px; text-align: center; }
  .header h1 { color: white; font-size: 28px; margin: 0 0 8px; }
  .header p { color: rgba(255,255,255,0.8); margin: 0; font-size: 15px; }
  .body { padding: 36px 40px; }
  .greeting { font-size: 18px; color: #1a202c; margin-bottom: 16px; font-weight: 600; }
  .message { color: #4a5568; font-size: 15px; line-height: 1.7; margin-bottom: 28px; }
  .detail-card { background: #f7fafc; border-radius: 12px; padding: 24px; margin-bottom: 28px; border-left: 4px solid #1abc9c; }
  .detail-row { display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #e2e8f0; font-size: 14px; }
  .detail-row:last-child { border-bottom: none; }
  .detail-label { color: #718096; font-weight: 500; }
  .detail-value { color: #1a202c; font-weight: 700; text-align: right; }
  .badge { display: inline-block; background: #fef3c7; color: #92400e; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 700; }
  .footer { background: #f7fafc; padding: 24px 40px; text-align: center; font-size: 13px; color: #718096; border-top: 1px solid #e2e8f0; }
  .logo { font-size: 22px; font-weight: 800; color: #0d2137; }
  .logo span { color: #1abc9c; }
</style>
</head>
<body>
<div class="wrapper">
  <div class="header">
    <div style="font-size:48px; margin-bottom:12px;">📅</div>
    <h1>New Appointment Booking</h1>
    <p>BookEase – Smart Appointment Platform</p>
  </div>
  <div class="body">
    @if($recipientType === 'customer')
      <div class="greeting">Hello, {{ $appointment->customer->name }}! 👋</div>
      <div class="message">
        Your appointment has been successfully booked and is <strong>awaiting provider approval</strong>.
        You'll receive another email once it's confirmed.
      </div>
    @else
      <div class="greeting">Hello, {{ $appointment->provider->user->name }}! 👋</div>
      <div class="message">
        You have a <strong>new appointment request</strong> from a customer.
        Please log in to approve or reject it at your earliest convenience.
      </div>
    @endif

    <div class="detail-card">
      <div class="detail-row">
        <span class="detail-label">📋 Service</span>
        <span class="detail-value">{{ $appointment->service->name ?? 'General Consultation' }}</span>
      </div>
      <div class="detail-row">
        <span class="detail-label">🏥 Provider</span>
        <span class="detail-value">{{ $appointment->provider->user->name }}</span>
      </div>
      <div class="detail-row">
        <span class="detail-label">👤 Customer</span>
        <span class="detail-value">{{ $appointment->customer->name }}</span>
      </div>
      <div class="detail-row">
        <span class="detail-label">📅 Date</span>
        <span class="detail-value">{{ $appointment->date->format('l, F j, Y') }}</span>
      </div>
      <div class="detail-row">
        <span class="detail-label">⏰ Time</span>
        <span class="detail-value">{{ substr($appointment->start_time, 0, 5) }} – {{ substr($appointment->end_time, 0, 5) }}</span>
      </div>
      <div class="detail-row">
        <span class="detail-label">🔖 Status</span>
        <span class="detail-value"><span class="badge">⏳ Pending Approval</span></span>
      </div>
      @if($appointment->notes)
      <div class="detail-row">
        <span class="detail-label">📝 Notes</span>
        <span class="detail-value" style="max-width:200px;">{{ $appointment->notes }}</span>
      </div>
      @endif
    </div>

    @if($recipientType === 'provider')
      <div style="text-align:center;">
        <a href="{{ url('/provider/appointments') }}"
           style="display:inline-block;background:#1abc9c;color:white;text-decoration:none;padding:14px 32px;border-radius:10px;font-weight:700;font-size:15px;">
          Review Appointment →
        </a>
      </div>
    @else
      <div style="text-align:center;">
        <a href="{{ url('/customer/history') }}"
           style="display:inline-block;background:#0d2137;color:white;text-decoration:none;padding:14px 32px;border-radius:10px;font-weight:700;font-size:15px;">
          View My Bookings →
        </a>
      </div>
    @endif
  </div>
  <div class="footer">
    <div class="logo">Book<span>Ease</span></div>
    <p style="margin:8px 0 0;">© {{ date('Y') }} BookEase. All rights reserved.</p>
    <p style="margin:4px 0 0;font-size:12px;">You received this email because of an action on your BookEase account.</p>
  </div>
</div>
</body>
</html>
