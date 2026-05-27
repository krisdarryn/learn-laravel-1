@php use App\IdeaStatus; @endphp
@props(['idea' => new App\Models\Idea() ,
        'statuses' => IdeaStatus::cases()
        ])

<x-modal 
  name="{{ $idea->exists ? 'edit-idea' : 'create-idea' }}" 
  title="{{ $idea->exists ? 'Edit Idea' : 'Create Idea' }}"
>
  <form 
    x-data="{
      status: @js(old('status', $idea->status->value)),
      newLink: '',
      links: @js(old('links', $idea->links ?? [])),
      newStep: '',
      steps: @js(old('steps', $idea->steps->map(fn($step) => $step->description)))
    }"
    action="{{ $idea->exists ? route('ideas.update', $idea) : route('ideas.store') }}" 
    method="POST"
    enctype="multipart/form-data"
  >
    @csrf
    @if ($idea->exists)
      @method('PATCH')
    @endif
    <x-form.field
      label="Title"
      name="title"
      placeholder="Enter an idea for your title"
      autofocus
      :value="$idea->title"
    />

    <div class="my-4">
      <label for="status" class="label mb-2">Status</label>
      <div class="flex gap-x-4 space-y-2">
        @foreach (App\IdeaStatus::cases() as $status)
          <button
            type="button"
            @click="status = @js($status->value)"
            class="btn flex items-center justify-center gap-2 rounded-xl py-1 flex-1 border text-xs cursor-pointer h-10"
            :class="{'btn-outlined': status !== @js($status->value)}"
          ">
            {{ $status->label() }}
          </button>
        @endforeach

        <input type="hidden" name="status" :value="status" class="input">
      </div>
      <x-form.error name="status"/>
    </div>

    <x-form.field
      label="Description"
      name="description"
      placeholder="Describe your idea..."
      :value="$idea->description"
      type="textarea"
    />

    <div class="space-y-2">
      <label for="image" class="label">Featured Image</label>
      @if($idea->image_path)
        <div class="rounded-lg overflow-hidden space-y-2">
          <img src="{{asset('storage/'.$idea->image_path)}}" alt=""
              class="w-full h-auto aspect-video mx-auto mb-2 rounded-lg">

          <button type="submit" class="w-full btn btn-outlined h-10 w-content" form="delete-image-form">Remove Image</button>
        </div>
      @endif
      <input type="file" name="image" accept="image/*">
      <x.form.error name="image" />
    </div>

    <div>
      <fieldset class="space-y-3 mt-4">
        <legend>Actionable Steps</legend>

        <x-form.error name="steps"/>

        <template x-for="(item, index) in steps" :key="index">
          <div class="flex gap-x-5 items-center">
            <input type="text" name="steps[]" x-model="item" class="input" readonly> 
            <button 
              type="button" 
              @click="steps.splice(index, 1)"
              class="form-muted-icon"
            >
              Remove
            </button>
          </div>
        </template>

        <div class="flex gap-x-5 items-center">
          <input 
            x-model="newStep"
            type="text"
            id="new-step"
            placeholder="Actionable step"
            class="input flex-1"
            spellcheck="false"
          >
          <button 
            type="button" 
            @click="steps.push(newStep.trim()); newStep = '';"
            :disabled="newStep.trim().length === 0"
            class="btn btn-outlined"
          >
            Add more Step
          </button>
        </div>
      </fieldset>
    </div>

    <div>
      <fieldset class="space-y-3 mt-4">
        <legend>Links</legend>

        <x-form.error name="links"/>

        <template x-for="(item, index) in links" :key="index">
          <div class="flex gap-x-5 items-center">
            <input type="text" name="links[]" x-model="item" class="input" readonly> 
            <button 
              type="button" 
              @click="links.splice(index, 1)"
              class="form-muted-icon"
            >
              Remove
            </button>
          </div>
        </template>

        <div class="flex gap-x-5 items-center">
          <input 
            x-model="newLink"
            type="url"
            id="new-link"
            placeholder="https://www.example.com"
            class="input flex-1"
            spellcheck="false"
          >
          <button 
            type="button" 
            @click="links.push(newLink.trim()); newLink = '';"
            :disabled="newLink.trim().length === 0"
            class="btn btn-outlined"
          >
            Add more link
          </button>
        </div>
      </fieldset>
    </div>

    <div class="flex justify-end gap-x-5 mt-4">
      <button
          type="button"
          @click="$dispatch('close-modal')"
          class="btn btn-outlined font-bold hover:text-red-500/70 hover:font-extrabold"
        >
          Cancel
        </button>
        <button id="create-button"
          type="submit"
          class="btn"
        >
          {{ $idea->exists ? 'Update' : 'Create' }}
        </button>
    </div>
  </form>
  
  @if ($idea->image_path)
    <form id="delete-image-form" action="{{ route('ideas.image.destroy', $idea) }}" method="POST">
      @csrf
      @method('DELETE')
    </form>
  @endif
</x-modal>