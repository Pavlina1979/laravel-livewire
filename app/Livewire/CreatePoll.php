<?php

namespace App\Livewire;

use App\Models\Poll;
use Livewire\Component;
use Livewire\Attributes\Validate;

class CreatePoll extends Component
{

  #[Validate]
  public $title = '';

  #[Validate]
  public $options = ['First'];

  protected $rules = [
    'title' => 'required|min:3',
    'options' => 'required|array|min:1',
    'options.*' => 'required|min:3'
  ];

  protected $messages = [
    'options.*' => 'The option cant be empty'
  ];

  public function render()
  {
    return view('livewire.create-poll');
  }

  public function addOption()
  {
    $this->options[] = '';
  }

  public function removeOption($index)
  {
    unset($this->options[$index]);
    $this->options = array_values($this->options);
  }

  public function createPoll()
  {

    $this->validate();

    Poll::create([
      'title' => $this->title
    ])->options()->createMany(
        collect($this->options)
          ->map(fn($option) => ['name' => $option])
          ->all()
      );

    // foreach ($this->options as $optionName) {
    //   $poll->options()->create(['name' => $optionName]);
    // }



    $this->reset(['title', 'options']);

    $this->dispatch('pollCreated');

  }
}
