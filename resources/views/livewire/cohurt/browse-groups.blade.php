{{-- Supreme Ideas CRM Phase 5 §3 — open Cohurt groups, discoverable without an invite. --}}
<div>
<x-nx.page>
    <h1 class="ns-h1" style="margin-top:6px">Find a group</h1>
    <p class="ns-sub">Join a group already forming around the product you're interested in.</p>

    <div style="margin-top:14px;display:flex;gap:8px;flex-wrap:wrap">
        <button type="button" wire:click="$set('productId', null)" class="ns-cta ns-cta--pill ns-cta--sm {{ $productId === null ? '' : 'ns-cta--ghost' }}">All</button>
        @foreach ($products as $product)
            <button type="button" wire:click="$set('productId', {{ $product->id }})" class="ns-cta ns-cta--pill ns-cta--sm {{ $productId === $product->id ? '' : 'ns-cta--ghost' }}">{{ $product->name }}</button>
        @endforeach
    </div>

    <div style="display:flex;flex-direction:column;gap:10px;margin-top:18px">
        @forelse ($groups as $group)
            <div wire:key="group-{{ $group->id }}" class="ns-card ns-ring">
                <div class="ns-card__row" style="justify-content:space-between;align-items:flex-start">
                    <div>
                        <b style="font-size:16px">{{ $group->name }}</b>
                        <p class="ns-small" style="margin-top:2px">{{ $group->product->name }} · {{ $group->members->count() }} member{{ $group->members->count() === 1 ? '' : 's' }} so far</p>
                        @if ($group->description)
                            <p class="ns-sub" style="margin-top:6px">{{ $group->description }}</p>
                        @endif
                    </div>
                    <button type="button" wire:click="join({{ $group->id }})" wire:loading.attr="disabled" wire:target="join({{ $group->id }})" class="ns-cta ns-cta--pill ns-cta--sm" style="flex:none">
                        <span wire:loading.remove wire:target="join({{ $group->id }})">Join</span>
                        <span wire:loading wire:target="join({{ $group->id }})">Joining…</span>
                    </button>
                </div>
            </div>
        @empty
            <div class="ns-card ns-ring" style="text-align:center;padding:30px">
                <p class="ns-sub">No open groups right now{{ $productId ? ' for this product' : '' }}.</p>
            </div>
        @endforelse
    </div>
</x-nx.page>
</div>
