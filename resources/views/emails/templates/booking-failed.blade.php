@extends('emails.layouts.master')
@section('content')
    <tr>
        <td style="padding: 36px 30px 20px 30px;">
            <h4
                style=" margin: 0 0 16px 0; font-size: 18px; font-weight: bold; color: #000000; text-align: left; line-height: 1.2;">
                Hello {{$name}}! 🚀
            </h4>
            <p style="margin: 0 0 25px 0; font-size: 16px; color: #000000; text-align: left;">
                Your apartment booking was not successful.
            </p>
        </td>
    </tr>
@endsection

