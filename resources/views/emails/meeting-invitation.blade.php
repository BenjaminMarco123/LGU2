<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meeting Invitation</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            margin: 0;
            padding: 0;
            background-color: #f8f9fa;
        }
        .email-container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .header {
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: 600;
        }
        .header .subtitle {
            font-size: 16px;
            opacity: 0.9;
            margin-top: 8px;
        }
        .content {
            padding: 40px;
        }
        .meeting-details {
            background: #f8fafc;
            border-radius: 8px;
            padding: 25px;
            margin: 25px 0;
            border-left: 4px solid #3b82f6;
        }
        .detail-row {
            display: flex;
            margin-bottom: 15px;
            align-items: flex-start;
        }
        .detail-label {
            font-weight: 600;
            color: #4b5563;
            min-width: 140px;
            font-size: 15px;
        }
        .detail-value {
            flex: 1;
            font-size: 15px;
            color: #1f2937;
        }
        .committee-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 5px;
        }
        .committee-tag {
            background: #dbeafe;
            color: #1e40af;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 500;
        }
        .location-badge {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 500;
            font-size: 14px;
            margin-top: 10px;
        }
        .location-online {
            background: #dcfce7;
            color: #166534;
        }
        .location-onsite {
            background: #fef3c7;
            color: #92400e;
        }
        .agenda-section {
            background: #fefce8;
            border-radius: 8px;
            padding: 20px;
            margin-top: 25px;
            border: 1px solid #fde047;
        }
        .footer {
            background: #f8fafc;
            padding: 25px 40px;
            text-align: center;
            border-top: 1px solid #e5e7eb;
            color: #6b7280;
            font-size: 14px;
        }
        .action-button {
            display: inline-block;
            background: #3b82f6;
            color: white;
            text-decoration: none;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: 500;
            margin-top: 20px;
            transition: background-color 0.3s;
        }
        .action-button:hover {
            background: #2563eb;
        }
        .calendar-link {
            display: inline-block;
            background: #10b981;
            color: white;
            text-decoration: none;
            padding: 8px 16px;
            border-radius: 6px;
            font-size: 14px;
            margin-top: 15px;
        }
        @media (max-width: 600px) {
            .content {
                padding: 25px;
            }
            .detail-row {
                flex-direction: column;
                margin-bottom: 20px;
            }
            .detail-label {
                min-width: auto;
                margin-bottom: 5px;
            }
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <h1>📅 Committee Meeting Invitation</h1>
            <div class="subtitle">{{ $isConfirmation ? 'Meeting Scheduled Confirmation' : 'You are cordially invited to attend' }}</div>
        </div>
        
        <div class="content">
            @if(!$isConfirmation && $member)
                <p>Dear <strong>{{ $member->name }}</strong>,</p>
            @elseif($isConfirmation)
                <p>Dear <strong>{{ $creator->name }}</strong>,</p>
            @else
                <p>Dear Committee Member,</p>
            @endif
            
            <p>You are receiving this email regarding the following committee meeting:</p>
            
            <div class="meeting-details">
                <h2 style="margin: 0 0 20px 0; color: #1e40af;">{{ $meeting->title }}</h2>
                
                <div class="detail-row">
                    <div class="detail-label">📅 Date:</div>
                    <div class="detail-value"><strong>{{ $formattedDate }}</strong></div>
                </div>
                
                <div class="detail-row">
                    <div class="detail-label">⏰ Time:</div>
                    <div class="detail-value"><strong>{{ $formattedTime }}</strong></div>
                </div>
                
                <div class="detail-row">
                    <div class="detail-label">📍 Location:</div>
                    <div class="detail-value">
                        <div><strong>{{ $meeting->location_type === 'online' ? 'Virtual Meeting' : 'On-site Meeting' }}</strong></div>
                        @if($meeting->location_details)
                            <div style="margin-top: 5px;">{{ $meeting->location_details }}</div>
                        @endif
                        <div class="location-badge {{ $meeting->location_type === 'online' ? 'location-online' : 'location-onsite' }}">
                            {{ $meeting->location_type === 'online' ? '🔗 Online Meeting' : '🏢 On-site Meeting' }}
                        </div>
                    </div>
                </div>
                
                <div class="detail-row">
                    <div class="detail-label">👥 Committees:</div>
                    <div class="detail-value">
                        <div class="committee-tags">
                            @foreach($meeting->committees as $committee)
                                <span class="committee-tag">{{ $committee }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>
                
                @if($creator)
                <div class="detail-row">
                    <div class="detail-label">📋 Organized by:</div>
                    <div class="detail-value">{{ $creator->name }}</div>
                </div>
                @endif
            </div>
            
            @if($meeting->agenda)
            <div class="agenda-section">
                <h3 style="margin: 0 0 15px 0; color: #92400e;">📋 Meeting Agenda</h3>
                <div style="white-space: pre-line; color: #4b5563;">{{ $meeting->agenda }}</div>
            </div>
            @endif
            
            <div style="margin-top: 30px; text-align: center;">
                @if(!$isConfirmation)
                <p style="margin-bottom: 20px;">Please confirm your attendance at your earliest convenience.</p>
                <a href="{{ config('app.url') }}/meetings/{{ $meeting->id }}/rsvp" class="action-button">
                    📝 Confirm Attendance
                </a>
                @endif
                
                @if($meeting->location_type === 'online' && str_contains($meeting->location_details, 'http'))
                <div style="margin-top: 25px;">
                    <a href="{{ $meeting->location_details }}" class="calendar-link" style="background: #8b5cf6;">
                        🔗 Join Meeting Link
                    </a>
                </div>
                @endif
            </div>
            
            <div style="margin-top: 35px; padding-top: 20px; border-top: 1px solid #e5e7eb; font-size: 14px; color: #6b7280;">
                <p><strong>Meeting Details:</strong></p>
                <ul style="margin: 10px 0; padding-left: 20px;">
                    <li>Meeting ID: MTG-{{ str_pad($meeting->id, 6, '0', STR_PAD_LEFT) }}</li>
                    <li>Scheduled on: {{ $meeting->created_at->format('F j, Y \a\t g:i A') }}</li>
                    <li>Status: {{ ucfirst($meeting->status) }}</li>
                </ul>
            </div>
        </div>
        
        <div class="footer">
            <p style="margin: 0 0 10px 0;">
                <strong>{{ config('app.name', 'Committee Management System') }}</strong><br>
                Official Communication
            </p>
            <p style="margin: 10px 0; font-size: 13px;">
                This is an automated message. Please do not reply to this email.<br>
                For inquiries, contact the meeting organizer directly.
            </p>
            <p style="margin: 15px 0 0 0; font-size: 12px; opacity: 0.8;">
                © {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
            </p>
        </div>
    </div>
</body>
</html>