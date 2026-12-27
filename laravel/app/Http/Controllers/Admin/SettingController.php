<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\MailNotificationService;
use App\Services\Payment\RazorpayService;
use App\Services\SettingsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function __construct(
        private SettingsService $settings,
        private RazorpayService $razorpay,
        private MailNotificationService $mailer
    ) {}

    public function edit(): View
    {
        $values = $this->settings->all();
        $razorpayConfigured = $this->razorpay->isConfigured();
        $mailConfigured = $this->mailer->isMailConfigured();
        $mailDriver = (string) config('mail.default', 'log');

        return view('admin.settings.index', compact(
            'values',
            'razorpayConfigured',
            'mailConfigured',
            'mailDriver'
        ));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'store_name' => ['required', 'string', 'max:120'],
            'store_legal_name' => ['required', 'string', 'max:180'],
            'store_tagline' => ['nullable', 'string', 'max:200'],
            'support_email' => ['required', 'email', 'max:180'],
            'support_phone' => ['nullable', 'string', 'max:40'],
            'store_address' => ['nullable', 'string', 'max:400'],
            'currency_code' => ['required', 'string', 'size:3'],
            'currency_symbol' => ['required', 'string', 'max:6'],
            'delivery_fee' => ['required', 'numeric', 'min:0', 'max:100000'],
            'free_delivery_threshold' => ['required', 'numeric', 'min:0', 'max:1000000'],
            'tax_rate' => ['required', 'numeric', 'min:0', 'max:100'],
            'tax_label' => ['required', 'string', 'max:40'],
            'low_stock_threshold' => ['required', 'integer', 'min:1', 'max:1000'],
            'logo' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
            'favicon' => ['nullable', 'file', 'mimes:ico,png', 'max:512'],
        ]);

        $groups = [
            'store_name' => ['general', 'string'],
            'store_legal_name' => ['general', 'string'],
            'store_tagline' => ['general', 'string'],
            'support_email' => ['contact', 'string'],
            'support_phone' => ['contact', 'string'],
            'store_address' => ['contact', 'string'],
            'currency_code' => ['commerce', 'string'],
            'currency_symbol' => ['commerce', 'string'],
            'delivery_fee' => ['shipping', 'float'],
            'free_delivery_threshold' => ['shipping', 'float'],
            'tax_rate' => ['tax', 'float'],
            'tax_label' => ['tax', 'string'],
            'low_stock_threshold' => ['inventory', 'integer'],
        ];

        foreach ($groups as $key => [$group, $type]) {
            $value = $validated[$key] ?? '';
            if ($key === 'currency_code') {
                $value = strtoupper((string) $value);
            }
            $this->settings->set($key, $value, $group, $type);
        }

        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('branding', 'public');
            $this->settings->set('store_logo_path', $logoPath, 'branding', 'string');
        }

        if ($request->hasFile('favicon')) {
            $favPath = $request->file('favicon')->store('branding', 'public');
            $this->settings->set('store_favicon_path', $favPath, 'branding', 'string');
        }

        return back()->with('success', 'Store settings saved successfully.');
    }
}
