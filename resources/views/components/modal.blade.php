@props(['name', 'title', 'idea'])

<div
  x-data="{ show: false, name: @js($name)}"
  x-show="show"
  @open-modal.window="if($event.detail === @js($name)) { show = true; }"
  @close-modal="show = false"
  class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-xs"
  x-transition:enter="all ease-out duration-550"
  x-transition:enter-start="-translate-x-100"
  x-transition:enter-end="translate-x-0"
  x-transition:leave="all ease-out duration-250"
  x-transition:leave-start="opacity-100"
  x-transition:leave-end="opacity-0 -translate-x-100"
  role="dialog"
  aria-label="modal-{{ $name }}-title"
  :aria-hidden="!show"
  tabindex="-1"
>
  <x-card @click.away="show = false" class="shadow-xl max-w-2xl w-full max-h-[80dvh] overflow-auto">
    <div class="flex justify-between">
      <h2 id="modal-{{ $name }}-title" class="text-xl font-bold">{{ $title }}</h2>
      <button class="btn bg-red-400" href="#" @click="show = false">Close</button>
    </div>
    <div>
      {{ $slot }}  
    </div> 
  </x-card>
</div>