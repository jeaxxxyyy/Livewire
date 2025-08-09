<div>
    {{-- Stop trying to control. --}}
    <h1 class="text-2xl font-bold mb-4">Todo List</h1>
    <input type="text" wire:model="todo" wire:keydown.enter="addToDo" placeholder ="Add a new todo...">
    <b wire:click="addToDo">Add ToDo</b>
    <b wire:click="resetTodos">Reset ToDo</b>
    <ol class="list-dics pl-5">
        @foreach($todos as $todo)
        <li class="flex items-center space-x-2">
            {{ $todo }}

</li>

@endforeach
</ol>
</div>