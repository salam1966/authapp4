@props(['status'])
@php
  $map = [
    'draft' => 'secondary',
    'submitted' => 'info',
    'approved_supervisor' => 'primary',
    'approved_director' => 'success',
    'rejected' => 'danger',
    'paid' => 'warning',
  ];
  $class = $map[$status] ?? 'secondary';
@endphp
<span class="badge bg-{{ $class }}">{{ ucfirst(str_replace('_',' ',$status)) }}</span>
