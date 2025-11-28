@extends('emails.layouts.master')
@section('content')

    <h2 class="bg-gray-50">Invoice</h2>

    <div class="mb-6 overflow-x-auto">
        <p class="w-full">Invoice : {{$invoice_number}}</p>
        <p class="w-full">Name : {{$recipient_name}}</p>
        <p class="w-full">Email : {{$recipient_email}}</p>
        <p class="w-full">Phone : {{$recipient_phone}}</p>
        <p class="w-full">Check-Out : {{ \Carbon\Carbon::parse($check_in)->format('F j, Y') }}</p>
        <p class="w-full">Check-In : {{ \Carbon\Carbon::parse($check_out)->format('F j, Y') }}</p>
        <table class="w-full border-collapse">
            <thead class="bg-gray-50">
            <tr>
                <th
                    class="px-4 py-3 text-left text-sm font-semibold text-gray-700 border-b border-gray-200"
                >
                    Apartment Name
                </th>
                <th
                    class="px-4 py-3 text-left text-sm font-semibold text-gray-700 border-b border-gray-200"
                >
                    No. of Guests
                </th>
                <th
                    class="px-4 py-3 text-left text-sm font-semibold text-gray-700 border-b border-gray-200"
                >
                    Price
                </th>
                <th
                    class="px-4 py-3 text-left text-sm font-semibold text-gray-700 border-b border-gray-200"
                >
                    Duration
                </th>
                <th
                    class="px-4 py-3 text-left text-sm font-semibold text-gray-700 border-b border-gray-200"
                >
                    Total Amount (N)
                </th>
            </tr>
            </thead>
            <tbody>

            @foreach ($items as $item)
                <tr class="hover:bg-gray-50">
                    <td
                        class="px-4 py-3 text-sm text-gray-700 border-b border-gray-200"
                    >
                        {{ $item['apartment_name'] }}
                    </td>
                    <td
                        class="px-4 py-3 text-sm text-gray-700 border-b border-gray-200"
                    >
                        {{ $item['guests'] }}
                    </td>
                    <td
                        class="px-4 py-3 text-sm text-gray-700 border-b border-gray-200"
                    >
                        {{ $item['price'] }}/night
                    </td>
                    <td
                        class="px-4 py-3 text-sm text-gray-700 border-b border-gray-200"
                    >
                        {{ $item['duration'] }} nights
                    </td>
                    <td
                        class="px-4 py-3 text-sm font-medium text-gray-700 border-b border-gray-200"
                    >
                        {{ $item['amount'] }}
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
        <div class="mb-6 overflow-x-auto">
            <table class="w-full border-collapse">
                <tr>
                    <td class="px-4 py-3 text-left text-sm font-semibold text-gray-700 border-b border-gray-200">Caution
                        Fee: <span><i>(Refundable) - if there are no incurred damages</i></span>
                    </td>
                    <td class="px-4 py-3 text-right text-sm font-semibold text-gray-700 border-b border-gray-200">
                        N{{ $caution_fee }}</td>
                </tr>
                <tr>
                    <td class="px-4 py-3 text-left text-sm font-semibold text-gray-700 border-b border-gray-200">
                        Total:
                    </td>
                    <td class="px-4 py-3 text-right text-sm font-semibold text-gray-700 border-b border-gray-200">
                        N{{ $total }}</td>
                </tr>
            </table>
        </div>
    </div>
@endsection
