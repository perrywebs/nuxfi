@extends('layouts.admin-dash')
@section('title', 'Upgrade Packages')
@section('content')

    <x-admin.page-header title="Account Upgrade Packages" subtitle="Create, edit and manage the levels users can upgrade to.">
        <x-slot name="actions">
            <a href="{{ route('admin.upgrade-requests.index') }}" class="inline-flex items-center gap-1.5 bg-surface-card border border-border text-content hover:bg-surface-alt rounded-lg px-4 py-2 text-sm font-medium transition-colors">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25zM6.75 12h.008v.008H6.75V12zm0 3h.008v.008H6.75V15zm0 3h.008v.008H6.75V18z" /></svg>
                Review Requests
            </a>
            <a href="{{ route('admin.upgrade-packages.create') }}" class="inline-flex items-center gap-1.5 bg-primary text-primary-foreground hover:bg-primary-hover rounded-lg px-4 py-2 text-sm font-medium transition-colors">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                New Package
            </a>
        </x-slot>
    </x-admin.page-header>

    @if(session('success'))
        <div class="mt-4"><x-admin.alert type="success" :dismissible="true">{{ session('success') }}</x-admin.alert></div>
    @endif
    @if(session('message'))
        <div class="mt-4"><x-admin.alert type="danger" :dismissible="true">{{ session('message') }}</x-admin.alert></div>
    @endif

    <div class="mt-6">
        <x-admin.table-card title="Packages">
            <table class="w-full text-sm text-left">
                <thead>
                    <tr class="bg-surface-alt text-content-muted text-xs uppercase tracking-wide">
                        <th class="px-5 py-3 font-medium">Package</th>
                        <th class="px-5 py-3 font-medium">Price</th>
                        <th class="px-5 py-3 font-medium">Order</th>
                        <th class="px-5 py-3 font-medium">Status</th>
                        <th class="px-5 py-3 font-medium">Requests</th>
                        <th class="px-5 py-3 font-medium">Users on level</th>
                        <th class="px-5 py-3 font-medium text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @forelse($packages as $package)
                        <tr class="hover:bg-surface-alt/50 transition-colors align-top">
                            <td class="px-5 py-4">
                                <p class="font-medium text-content">{{ $package->name }}</p>
                                @if($package->description)
                                    <p class="text-xs text-content-muted mt-1 max-w-md">{{ \Illuminate\Support\Str::limit($package->description, 120) }}</p>
                                @endif
                            </td>
                            <td class="px-5 py-4 font-medium text-content whitespace-nowrap">{{ $package->currency }}{{ number_format((float) $package->price, 2) }}</td>
                            <td class="px-5 py-4 text-content-secondary">{{ $package->sort_order }}</td>
                            <td class="px-5 py-4">
                                <x-admin.badge :type="$package->is_active ? 'success' : 'danger'">{{ $package->is_active ? 'Active' : 'Inactive' }}</x-admin.badge>
                            </td>
                            <td class="px-5 py-4 text-content-secondary whitespace-nowrap">
                                <span class="font-medium text-content">{{ $package->requests_count }}</span> total
                                <span class="block text-xs text-content-muted">{{ $package->pending_requests_count }} pending · {{ $package->approved_requests_count }} approved</span>
                                @if($package->requests_count > 0)
                                    <a href="{{ route('admin.upgrade-requests.index', ['package_id' => $package->id]) }}" class="inline-block text-xs font-medium text-primary hover:underline mt-1">View purchasers</a>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-content-secondary">{{ $package->users_count }}</td>
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-3">
                                    <a href="{{ route('admin.upgrade-packages.edit', $package->id) }}" class="text-sm font-medium text-primary hover:text-primary-hover transition-colors">Edit</a>

                                    <form action="{{ route('admin.upgrade-packages.toggle', $package->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="text-sm font-medium {{ $package->is_active ? 'text-warning' : 'text-success' }} hover:opacity-80 transition-opacity">
                                            {{ $package->is_active ? 'Deactivate' : 'Activate' }}
                                        </button>
                                    </form>

                                    @if($package->requests_count === 0)
                                        <form action="{{ route('admin.upgrade-packages.destroy', $package->id) }}" method="POST"
                                              onsubmit="return confirm('Delete this package? This cannot be undone.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-sm font-medium text-danger hover:opacity-80 transition-opacity">Delete</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-10 text-center text-content-muted">
                                No upgrade packages yet. <a href="{{ route('admin.upgrade-packages.create') }}" class="text-primary font-medium hover:underline">Create the first package</a>.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </x-admin.table-card>
    </div>

@endsection
