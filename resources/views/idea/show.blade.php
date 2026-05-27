
<x-layout.layout :title="$idea->title">
    <div class="font-bold max-w-4xl mx-auto">
      <div class="flex justify-between items-center mb-4">
        <a href="{{route('ideas.index')}}" class="flex items-center gap-2 text-sm font-medium underline">
          < Back to Ideas
        </a>
        <div class="gap-x-3 flex items-center">
          <button
            x-data
            class="btn btn-outlined"
            data-test="edit-idea-button"
            @click="$dispatch('open-modal', 'edit-idea')"
          >
            Edit
          </button>
          <form action="{{route('ideas.destroy', $idea->id)}}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-outlined hover:text-red-500">Delete</button>
          </form>
        </div>
  
      </div>
      @if($idea->image_path)
  
        <div class="rounded-lg overflow-hidden ">
          <img src="{{asset('storage/'.$idea->image_path)}}" alt=""
               class="w-full h-auto aspect-video mx-auto mb-2 rounded-lg">
        </div>
      @endif
      <h3 class="text-foreground text-lg mb-3">{{$idea->title}}</h3>
  
      <div @class(['border border-border rounded-lg bg-card p-4 md:text-sm']) >
        <div class="flex items-center gap-2">
            <x-idea.status-label status="{{ $idea->status }}">
                {{  $idea->status->label() }}
            </x-idea.status-label>
            <p class="text-xs text-muted-foreground">{{ $idea->created_at->diffForHumans() }}</p>
        </div>
  
        <div class="mt-5 description">{!! $idea->description !!}</div>

        @if ($idea->steps())
            <div>
                <h3 class="font-bold text-xl mt-6">Actionable Steps</h3>
                <div class="mt3 space-y-2">
                    @foreach ($idea->steps as $step)
                        <x-card class="font-medium flex gap-1 item-center">
                            <form method="POST" action="{{ route('step.update', $step) }}">
                              @csrf
                              @method('Patch')
                              <div class="flex items-center gap-x-3">
                                <label for="btn-step-{{$step->id}}"
                                  class="cursor-pointer flex gap-2 hover:text-white {{$step->completed ? 'line-through text-muted-foreground':''}} ">
                                <button 
                                  type="submit"
                                  name="btn-step"
                                  id="btn-step-{{ $step->id }}"
                                  class="size-5 flex items-center justify-center rounded-lg text-primary-foreground border
                                    border-primary {{$step->completed ? 'bg-primary': ''}}">
                                  &check;
                                </button>
                                <span>{{ $step->description }}</span>
                              </div>
                            </form>
                        </x-card>
                    @endforeach
                </div>
            </div>
        @endif

        @if ($idea->links->count())
            <div>
                <h3 class="font-bold text-xl mt-6">Links</h3>
                <div class="mt3 space-y-2">
                    @foreach ($idea->links as $link)
                        <x-card href="{{ $link }}" class="text-primary font-medium flex gap-1 item-center">
                            {{  $link }}
                        </x-card>
                    @endforeach
                </div>
            </div>
        @endif
      </div>
  
      <x-idea.modal :idea="$idea"/>
  
    </div>
</x-layout.layout>
  