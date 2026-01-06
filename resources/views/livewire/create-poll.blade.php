<div>
  <form wire:submit.prevent="createPoll" method="POST">
    <label for="">Poll title</label>
    <input type="text" wire:model.live="title"/>
    @error('title')<div> {{ $message }}</div>@enderror

    <div class="my-4">
      <button class="btn" wire:click.prevent="addOption">Add Option</button>
    </div>

    <div>
      @foreach ($options as $index => $option)
       <div class="my-4">
        <label for="">Option {{ $index + 1 }}</label>
      </div>
      <div class="flex gap-2">
        <input type="text" wire:model="options.{{ $index }}">
        
        <button class="btn" wire:click.prevent="removeOption({{ $index }})">Remove</button>
      </div>
      @error("options.{$index}")<div> {{ $message }} </div>@enderror
      @endforeach
    </div>

    <button class="btn mt-8" type="submit">Create Poll</button>
  </form>
</div>