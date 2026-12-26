@extends('admin.layouts.app')

@section('title', 'Customers')
@section('heading', 'Customers')

@section('content')
<div class="bg-white border border-hairline">
    <form method="GET" class="p-4 border-b border-hairline flex gap-2">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Search name or email..." class="field h-9 text-xs max-w-xs">
        <button type="submit" class="bg-ink text-white px-4 h-9 text-xs font-black uppercase">Search</button>
    </form>
    <div class="overflow-x-auto">
        <table class="w-full text-xs">
            <thead class="bg-surface text-[10px] font-black uppercase tracking-widest text-muted"><tr>
                <th class="text-left px-5 py-3">Customer</th><th class="text-left px-3 py-3">Phone</th>
                <th class="text-right px-3 py-3">Orders</th><th class="text-right px-3 py-3">Lifetime Value</th>
                <th class="text-left px-3 py-3">Joined</th><th class="text-right px-5 py-3">Action</th>
            </tr></thead>
            <tbody class="divide-y divide-hairline">
                @forelse ($customers as $c)
                    <tr class="hover:bg-surface">
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-3">
                                <span class="w-8 h-8 bg-ink text-lime flex items-center justify-center text-[11px] font-black shrink-0">{{ $c->initials }}</span>
                                <div><p class="font-bold">{{ $c->name }}</p><p class="text-muted">{{ $c->email }}</p></div>
                            </div>
                        </td>
                        <td class="px-3 py-3 text-muted">{{ $c->phone ?: '—' }}</td>
                        <td class="px-3 py-3 text-right font-bold">{{ $c->orders_count }}</td>
                        <td class="px-3 py-3 text-right font-black">{{ money($c->total_spent ?? 0) }}</td>
                        <td class="px-3 py-3 text-muted">{{ $c->created_at->format('d M Y') }}</td>
                        <td class="px-5 py-3 text-right"><a href="{{ route('admin.customers.show', $c) }}" class="font-bold underline">Profile</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="p-10 text-center text-muted">No customers found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($customers->hasPages())<div class="p-4 border-t border-hairline">{{ $customers->links() }}</div>@endif
</div>
@endsection
