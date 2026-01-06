<div>
  @forelse ($polls as $poll)
    <h3>{{ $poll->title }}</h3>

    @foreach ($poll->options as $option)
    <button class="btn" wire:click="vote({{ $option->id }})">Vote</button>
      {{ $option->name }} ({{ $option->votes->count() }})
    @endforeach

    @empty
    <p>No polls</p>
  @endforelse
</div>