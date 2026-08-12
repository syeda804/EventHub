@extends('layouts.app')
@section('title', 'Payment Cancelled')

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm text-center"
             style="border-radius:24px;overflow:hidden;">

            {{-- Header --}}
            <div style="background:linear-gradient(135deg,#dc3545,#e94560);padding:40px;">
                <div style="width:80px;height:80px;background:rgba(255,255,255,0.2);
                            border-radius:50%;display:flex;align-items:center;
                            justify-content:center;margin:0 auto 15px;font-size:40px;">
                    ❌
                </div>
                <h4 style="color:#fff;font-weight:900;margin:0;">Payment Cancelled</h4>
                <p style="color:rgba(255,255,255,0.8);margin-top:8px;font-size:15px;">
                    No charges were made to your account
                </p>
            </div>

            {{-- Body --}}
            <div class="p-5">
                <div style="background:#f8f9fa;border-radius:16px;padding:20px;margin-bottom:25px;">
                    <i class="bi bi-info-circle text-muted" style="font-size:30px;"></i>
                    <div style="font-size:14px;color:#666;margin-top:10px;line-height:1.7;">
                        Your payment was cancelled. No charges were made.
                        You can try again or browse other events.
                    </div>
                </div>

                <div class="d-flex gap-3 justify-content-center">
                    <a href="{{ route('payment.checkout', $event) }}"
                       style="flex:1;background:linear-gradient(135deg,#e94560,#f97316);
                              color:#fff;padding:14px;border-radius:12px;font-size:14px;
                              font-weight:700;text-decoration:none;text-align:center;
                              transition:all 0.3s;box-shadow:0 5px 15px rgba(233,69,96,0.3);"
                       onmouseover="this.style.transform='translateY(-2px)'"
                       onmouseout="this.style.transform=''">
                        <i class="bi bi-arrow-repeat me-2"></i>Try Again
                    </a>
                    <a href="{{ route('events.browse') }}"
                       style="flex:1;background:#f8f9fa;color:#333;border:2px solid #eee;
                              padding:14px;border-radius:12px;font-size:14px;
                              font-weight:700;text-decoration:none;text-align:center;
                              transition:all 0.3s;"
                       onmouseover="this.style.borderColor='#333'"
                       onmouseout="this.style.borderColor='#eee'">
                        <i class="bi bi-search me-2"></i>Browse Events
                    </a>
                </div>
            </div>

        </div>
    </div>
</div>

@endsection