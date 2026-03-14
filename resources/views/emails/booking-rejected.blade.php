<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Appointment Update – BookEase</title>
<style>
  body { font-family: 'Segoe UI', Arial, sans-serif; background: #f0f4f8; margin: 0; padding: 0; }
  .wrapper { max-width: 600px; margin: 40px auto; background: white; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 24px rgba(0,0,0,0.08); }
  .header { background: linear-gradient(135deg, #7f1d1d 0%, #e74c3c 100%); padding: 40px 40px 32px; text-align: center; }
  .header h1 { color: white; font-size: 28px; margin: 0 0 8px; }
  .header p { color: rgba(255,255,255,0.85); margin: 0; font-size: 15px; }
  .body { padding: 36px 40px; }
  .greeting { font-size: 18px; color: #1a202c; margin-bottom: 16px; font-weight: 600; }
  .message { color: #4a5568; font-size: 15px; line-height: 1.7; margin-bottom: 28px; }
  .detail-card { background: #fff5f5; border-radius: 12px; padding: 24px; margin-bottom: 28px; border-left: 4px solid #e74c3c; }
  .detail-row { display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #fed7d7; font-size: 14px; }
  .detail-row:last-child { border-bottom: none; }
  .detail-label { color: #c53030; font-weight: 500; }
  .detail-value { color: #1a202c; font-weight: 700; text-align: right; max-width: 60%; }
  .badge { display: inline-block; background: #fed7d7; color: #742a2a; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 700; }
  .reason-box { background: #fffbeb; border: 1px solid #f6e05e; border-radius: 10px; padding: 16px; margin-bottom: 24px; font-size: 14px; color: #744210; }
  .footer { background: #f7fafc; padding: 24px 40px; text-align: center; font-size: 13px; color: #718096; border-top: 1px solid #e2e8f0; }
  .logo { font-size: 22px; font-weight: 800; color: #0d2137; }
  .logo span { color: #1abc9c; }
</style>
</head>
<body>
<div class="wrapper">
  <div class="header">
    <div style="font-size:48px; margin-bottom:12px;">❌</div>
    <h1>Appointment Not Confirmed</h1>
    <p>BookEase – Smart Appointment Platform</p>
  </div>
  <div class="body">
    <div class="greeting">Hi {{ $appointment->customer->name }},</div>
    <div class="message">
      We're sorry to inform you that your appointment request has been <strong>rejected</strong>
      by {{ $appointment->provider->user->name }}. Please don't be discouraged — you can book
      another available slot at your convenience.
    </div>

    @if($appointment->rejection_reason)
    <div class="reason-box">
      <strong>📝 Rejection Reason:</strong><br>
      {{ $appointment->rejection_reason }}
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
        <span class="detail-label">📅 Requested Date</span>
        <span class="detail-value">{{ $appointment->date->format('l, F j, Y') }}</span>
      </div>
      <div class="detail-row">
        <span class="detail-label">⏰ Time</span>
        <span class="detail-value">{{ substr($appointment->start_time, 0, 5) }} – {{ substr($appointment->end_time, 0, 5) }}</span>
      </div>
      <div class="detail-row">
        <span class="detail-label">🔖 Status</span>
        <span class="detail-value"><span class="badge">❌ Rejected</span></span>
      </div>
    </div>

    <div style="text-align:center; margin-bottom:20px;">
      <a href="{{ url('/customer/browse') }}"
         style="display:inline-block;background:#1abc9c;color:white;text-decoration:none;padding:14px 32px;border-radius:10px;font-weight:700;font-size:15px;margin-right:12px;">
        🔍 Find Another Provider
      </a>
      <a href="{{ url('/customer/history') }}"
         style="display:inline-block;background:#0d2137;color:white;text-decoration:none;padding:14px 32px;border-radius:10px;font-weight:700;font-size:15px;">
        My Bookings →
      </a>
    </div>

    <div class="message" style="font-size:13px; text-align:center; color:#718096;">
      The time slot has been released back — you can rebook it or choose a different one.
    </div>
  </div>
  <div class="footer">
    <div class="logo">Book<span>Ease</span></div>
    <p style="margin:8px 0 0;">© {{ date('Y') }} BookEase. All rights reserved.</p>
  </div>
</div>
</body>
</html>
