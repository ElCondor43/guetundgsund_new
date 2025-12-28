@props(['url'])
<tr>
<td class="header">
<a href="{{ $url }}" style="display: inline-block;">
@if (trim($slot) === 'Guet und Gsund by Sylvia Christ')
<img src="https://guetundgsund.com/img/logo-header.png" alt="Guet und Gsund Logo" style="width: 200px">
@else
{{ $slot }}
@endif
</a>
</td>
</tr>
