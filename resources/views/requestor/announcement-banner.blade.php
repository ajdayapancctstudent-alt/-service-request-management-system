{{-- Announcement Banner --}}
@php
    $activeAnnouncements = \App\Models\Announcement::where('is_active',true)
        -> where(function($q){
            $q->whereNull('available_from')
                ->orWhere('available_from','<=',now());
        })
        -> where(function($q){
            $q->whereNull('available_until')
                ->orWhere('available_until','>=',now());
        })
        ->orderByDesc('created_at')->get();
@endphp

@if($activeAnnouncements->isNotEmpty())
    <style>
        
        @keyframes pulse-green{
            0%, 100% {border-color:#16a34a; box-shadow: 0 0 0 rgba(22,163,74,0.4);}
            50% {border-color:#22c55e; box-shadow: 0 0 0 10px rgba(22,163,74,0.2);}
        }
        .announcement-pulse{
            animation: pulse-green 2s ease-in-out infinite;
        }
    </style>

    @foreach($activeAnnouncements as $ann)
        <div class="announcement-pulse"
            style="background: var(--bg-secondary);
                border: 2px solid #16a34a;
                border-radius: 1.5rem;
                padding: 1.25rem 1.5rem;
                margin-bottom: 1rem;
                display: flex;
                align-items: flex-start;
                gap: 1rem;">

            <div style="flex-shrink: 0; font-size: 1.35rem; margin-top:2px ">&#128226;</div>
            <div style="flex:1; min-width:0">
                <div style="font-weight: 700; font-size: 0.95rem; color: #16a34a; margin-bottom: 0.25rem;">
                    {{ $ann->title }}
                </div>
                <div style="font-size: 0.875rem; line-height: 1.6; color: var(--text);">
                    {{ $ann->body }}
                </div>
                <div style="font-size: 11px; color: var(--text-muted); margin-top: 0.37rem;">
                    Posted by IT Department
                    @if ($ann->available_until)
                        Expires {{ $ann->available_until->format('M d, Y h:i A') }}
                    @endif
                </div>
            </div>
        </div>
    @endforeach
@endif

