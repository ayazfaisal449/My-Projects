@if ($paymentMethod === 'Stripe')
    {{-- Card Value Start --}}
    <h6>Current Card</h6>
    <div
        style="width:300px;height:180px;background:linear-gradient(135deg,#ef4444,#7b31ff);color:#fff;border-radius:14px;padding:16px;box-shadow:0 10px 20px rgba(0,0,0,.18);display:flex;flex-direction:column;justify-content:space-between;font-family:system-ui,-apple-system,Segoe UI,Roboto,Helvetica,Arial,'Apple Color Emoji','Segoe UI Emoji';">

        <!-- top: chip + contactless + brand -->
        <div style="display:flex;align-items:center;justify-content:space-between;">
            <div style="display:flex;align-items:center;gap:8px;">
                <!-- chip -->
                <svg width="36" height="26" viewBox="0 0 36 26" xmlns="http://www.w3.org/2000/svg"
                    style="border-radius:6px;">
                    <rect x="0" y="0" width="36" height="26" rx="6" fill="#e6c873" />
                    <rect x="6" y="6" width="24" height="14" rx="3" fill="#f6dd99" opacity=".6" />
                    <path d="M6 13h24M12 6v14M24 6v14" stroke="#b99e4d" stroke-width="1" opacity=".8" />
                </svg>
                <!-- contactless -->
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" style="opacity:.85;">
                    <path d="M7 6a9 9 0 0 1 0 12" stroke="white" stroke-width="1.5" stroke-linecap="round" />
                    <path d="M10 8a6 6 0 0 1 0 8" stroke="white" stroke-width="1.5" stroke-linecap="round" />
                    <path d="M13 10a3 3 0 0 1 0 4" stroke="white" stroke-width="1.5" stroke-linecap="round" />
                </svg>
            </div>
            <div style="font-weight:700;font-size:12px;letter-spacing:.06em;text-transform:uppercase;opacity:.95;">
                {{ $paymentMethodInfo->brand ?? 'Card' }}
            </div>
        </div>

        <!-- number -->
        <div style="font-variant-numeric:tabular-nums;letter-spacing:.18em;font-weight:600;font-size:18px;">
            •••• •••• •••• {{ $paymentMethodInfo->last4 ?? '' }}
        </div>

        <!-- bottom: holder + expiry -->
        <div style="display:flex;align-items:flex-end;justify-content:space-between;">
            <div style="max-width:65%;">
                <div style="font-size:10px;opacity:.8;letter-spacing:.08em;text-transform:uppercase;margin-bottom:2px;">
                    Card Holder</div>
                <div style="font-size:13px;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                    {{ auth()->user()->name }}
                </div>
            </div>
            <div style="text-align:right;">
                <div style="font-size:10px;opacity:.8;letter-spacing:.08em;text-transform:uppercase;margin-bottom:2px;">
                    Valid Thru</div>
                <div style="font-size:13px;font-weight:700;">
                    {{ str_pad($paymentMethodInfo->exp_month ?? 0, 2, '0', STR_PAD_LEFT) }}/{{ $paymentMethodInfo->exp_year ?? '' }}
                </div>
            </div>
        </div>

    </div>
    {{-- Card Value End --}}

    <hr>
    {{-- Card Update Start --}}
    <div class="row mt-4">
        <h6>Update Card</h6>
        <div class="col-6">
            <label class="form-label mb-0 text-xs font-weight-bold">Card Number</label>
            <div class="input-group input-group-outline mb-3">
                <div id="card-number" type="text" class="form-control" placeholder="Card Number" name="card_number">
                </div>
            </div>
        </div>
        <div class="col-2">
            <label class="form-label mb-0 text-xs font-weight-bold">Card Expiry</label>
            <div class="input-group input-group-outline mb-3">
                <div id="card-expiry" type="month" class="form-control" name="card_expiry" placeholder="0000-00">
                </div>
            </div>
        </div>
        {{-- <div class="col-2">
        <label class="form-label mb-0 text-xs font-weight-bold">Expiry Year</label>
        <div class="input-group input-group-outline mb-3">
            <input  type="text" class="form-control" name="expiry_year" value="{{ $paymentMethodInfo->expiry_year ?? '' }}" placeholder="00">
        </div>
    </div> --}}
        <div class="col-2">
            <label class="form-label mb-0 text-xs font-weight-bold">CVC</label>
            <div class="input-group input-group-outline mb-3">
                <div id="card-cvc" type="text" class="form-control" name="cvc" placeholder="000"></div>
            </div>
        </div>

        <div id="card-errors" class="text-danger mt-2"></div>
    </div>
    <div class="text-end">
        <button type="button" class="btn btn-primary btn-sl mb-0 save-paymentMethod-info mt-4"
            data-action-url="{{ route('agent.setting.update.payment.method') }}">
            <span>Save Changes</span>
            <div id="savePaymentMethod-loader" class="spinner-border text-green-700 d-none overflow-hidden"
                role="status"
                style="height: 17px !important;width: 17px !important;margin-left: 5px;font-size: 16px;margin-top: 0;color: #ffffff;">
                <span class="sr-only">Loading...</span>
            </div>
        </button>
    </div>

    {{-- Card Update End --}}

@elseif($paymentMethod === 'PayPal')
 <div class="row mt-4">
        <div class="col-12 text-center">

            {{-- PayPal Logo --}}
            <img src="{{ asset('portal/assets/img/paypal.png') }}" alt="PayPal Logo" style="width: 100px; height: auto; margin-bottom: 15px;">

            {{-- Info Box --}}
            <div class="p-4 mx-auto" style=" max-width: 520px; background-color: #f9fafb; border: 1px solid #e0e0e0; border-radius: 12px; box-shadow: 0 2px 6px rgba(0,0,0,0.05);">
                <div class="d-inline-flex align-items-center bg-white border p-2 px-3 rounded shadow-sm"
                    style="font-size: 14px; color: #444;">
                    <img src="{{ asset('portal/assets/img/paypal.png') }}"
                        alt="PayPal Secure" style="width: 20px; height: 20px; margin-right: 8px;">
                        Your transaction will be completed through PayPal’s secure and encrypted checkout process.
                </div>
            </div>
        </div>
    </div>
@else
@endif
