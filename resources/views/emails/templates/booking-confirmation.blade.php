@extends('emails.layouts.master')
@section('content')
    <tr>
        <td style="padding: 36px 30px 20px 30px;">
            <h4
                style=" margin: 0 0 16px 0; font-size: 18px; font-weight: bold; color: #000000; text-align: left; line-height: 1.2;">
                Hello {{$name}}! 🚀
            </h4>
            <p style="margin: 0 0 25px 0; font-size: 16px; color: #000000; text-align: left;">
                Your apartment booking has been confirmed. We're excited to host
                you!
            </p>
            <ul style="margin: 0 0 25px 0; padding-left: 20px; color: #000000; font-size: 16px; line-height: 1.6;">
                <li style="margin-bottom: 4px;"><strong>Check-in :</strong> {{ \Carbon\Carbon::parse($check_in)->format('F j, Y') }}</li>
                <li style="margin-bottom: 4px;"><strong>Check-out :</strong> {{ \Carbon\Carbon::parse($check_out)->format('F j, Y') }}</li>
                <li style="margin-bottom: 4px;"><strong>Booking Reference :</strong> {{ $invoice_number }}</li>
                <li style="margin-bottom: 4px;"><strong>Duration :</strong> {{ $duration }}</li>
                <li style="margin-bottom: 4px;"><strong>Rate per night :</strong> N{{ $amount }}</li>
                <li style="margin-bottom: 4px;"><strong>Service fee :</strong> N{{ $caution_fee }}</li>
                <li style="margin-bottom: 4px;"><strong>Total Amount :</strong> N{{ $total }}</li>
            </ul>
            <h3 class="text-lg font-semibold text-gray-800 mb-2">
                Important Information
            </h3>
            <p style="margin: 0 0 72px 0; font-size: 16px; color: #000000; text-align: left;">
                <strong>Address: </strong> No 21, Sobo Arobiodu Street, Ikeja G.R.A, Lagos, Nigeria.
                <br>
                <br>
                <strong>Contact: </strong> Tobiloba Balogun (Building Manager): +234 (904) 792 175.
            </p>
            <a href="{{$link}}" target="_blank" style="margin: 0 0 32px 0;
          display: block;
          background-color: #ccc2a4;
          background-repeat: no-repeat;
          background-position: right 10px center;
          background-size: auto;
          color: #ffffff;
          text-decoration: none;
          padding: 15px 0;
          border-radius: 32px;
          text-align: center;
          font-size: 16px;
          cursor: pointer;
          position: relative;">
                Download Invoice
            </a>
            <h3 class="text-lg font-semibold text-gray-800 mb-2">
                What to Expect Next
            </h3>
            <p class="text-gray-600 mb-3">
                We'll send you a reminder email 48 hours before your check-in with
                final details and local recommendations.
            </p>
            <p class="text-gray-600">
                Need to modify your booking? You can contact our building / facility manager
                via our contact details on our website.
            </p>
            <h2 class="text-lg font-semibold text-gray-800 mb-3">
                Booking Policies
            </h2>
            <h4 class="text-lg font-semibold text-gray-800 mb-3">
                Check-in & Check-out Policy
            </h4>
            <p class="text-gray-600">
                Check-in: 1:00 PM, Check-out: Before 11:00 AM
            </p>
            <h4 class="text-lg font-semibold text-gray-800 mb-3">
                Cancellation Policy
            </h4>
            <p class="text-gray-600">
                Free cancellation up to 48 hours before check-in.
                Cancellations after this time will be charged the first
                night's stay.
            </p>
            <h4 class="text-lg font-semibold text-gray-800 mb-3">
                House Policy
            </h4>
            <ul>
                <li class="text-gray-600"><p class="text-gray-600"> No smoking. </p></li>
                <li class="text-gray-600"><p class="text-gray-600"> No parties or events.</p></li>
                <li class="text-gray-600"><p class="text-gray-600"> No pets allowed.</p></li>
                <li class="text-gray-600"><p class="text-gray-600"> Quiet hours from 10:00 PM to 7:00 AM.</p></li>
            </ul>
            <h4 class="text-lg font-semibold text-gray-800 mb-3">
                Refund Policy
            </h4>
            <p class="text-gray-600">
                A refundable Caution fee of N{{ $caution_fee }} will be refunded, if after it is ascertained that there are no damages acquired during your stay in the apartment.
            </p>
        </td>
    </tr>
@endsection

