<x-layout>
    <div class="">
        <header class="py-8 md:py-12">
            <h1 class="text-3xl font-bold">Ideas</h1>
            <p class="text-muted-foreground text-sm mt-2"> Capture your thoughts. Make a plan.</p>

            <x-card 
              x-data
              @click="$dispatch('open-modal', 'create-idea')"
              is="button"
              type="button"
              class="mt-10 cursor-pointer h-32 w-full text-left"
            >
              <p>What's the idea?</p>
            </x-card>

        </header>
        
        <div class="mb-3">
            <a href="/ideas" class="btn {{ request('status') ? 'btn-outlined' : ''}}">All <span class="text-sm pb-3">{{ $statusCounts->get('all') }}</span></a>
            @foreach (App\IdeaStatus::cases() as $status)
                <a 
                    href="/ideas?status={{ $status->value }}" 
                    class="btn {{ request('status') === $status->value ? '' : 'btn-outlined'}}"
                >
                    {{ $status->label() }} <span class="text-sm pb-3">{{ $statusCounts->get($status->value) }}</span>
                </a>
            @endforeach
        </div>
            
        <div class="text-muted-foreground space-y-4 grid md:grid-cols-2 gap-6">
            @foreach ($ideas as $idea)
                <x-card href="{{ route('ideas.show', $idea->id) }}">
                    @if($idea->image_path)
                      <div class="rounded-lg overflow-hidden mb-4 -mx-4 -mt-4">
                        <img src="{{asset('storage/'.$idea->image_path)}}" alt=""
                            class="w-full h-auto aspect-video mx-auto mb-2 rounded-lg">
                      </div>
                    @endif
                    <h3 class="text-foreground text-lg">{{ $idea->title }}</h3>
                    <div>
                        <x-idea.status-label status="{{ $idea->status }}">
                            {{  $idea->status->label() }}
                        </x-idea.status-label>
                    </div>
                    <div class="mt-5 line-clamp-3">{{ $idea->description }}</div>
                    <div>{{ $idea->created_at->diffForHumans() }}</div>
                </x-card>    
            @endforeach
        </div>
        <x-idea.modal />
  
    </div>
  </x-layout>
  