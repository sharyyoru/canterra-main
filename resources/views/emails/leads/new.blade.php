<x-mail::message>
# New Lead Received

A new inquiry has been submitted from **{{ $sourceLabel }}**.

## Contact Details

- **Name:** {{ $lead['name'] }}
- **Email:** {{ $lead['email'] }}
@if(!empty($lead['phone']))
- **Phone:** {{ $lead['phone'] }}
@endif

@if(!empty($lead['property_title']))
## Property Interest

**{{ $lead['property_title'] }}**
@endif

@if(!empty($lead['message']))
## Message

{{ $lead['message'] }}
@endif

<x-mail::button :url="config('app.url') . '/admin/leads/' . ($lead['id'] ?? '')">
View Lead Details
</x-mail::button>

---

This notification was sent automatically from the Canterra platform.

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
