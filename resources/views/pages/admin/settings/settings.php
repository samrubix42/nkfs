<?php

use App\Models\Setting;
use Illuminate\Support\Arr;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts::admin')] #[Title('Site settings')] class extends Component
{
    /** @var array<string, string> Values keyed like Setting::FIELDS, with dots swapped for "__" so Livewire can bind them. */
    public array $values = [];

    public function mount(): void
    {
        foreach (array_keys(Setting::FIELDS) as $key) {
            $this->values[$this->field($key)] = (string) config('site.'.$key);
        }
    }

    public function with(): array
    {
        return [
            'groups' => collect(Setting::FIELDS)
                ->map(fn (array $field, string $key) => ['key' => $key, 'name' => $this->field($key), 'label' => $field[1], 'type' => $field[3], 'required' => in_array('required', $field[2], true)])
                ->groupBy(fn (array $field) => Setting::FIELDS[$field['key']][0]),
        ];
    }

    public function save(): void
    {
        $rules = collect(Setting::FIELDS)->mapWithKeys(fn (array $field, string $key) => ['values.'.$this->field($key) => $field[2]])->all();
        $attributes = collect(Setting::FIELDS)->mapWithKeys(fn (array $field, string $key) => ['values.'.$this->field($key) => $field[1]])->all();

        $this->validate($rules, attributes: $attributes);

        Setting::put(collect(Setting::FIELDS)->mapWithKeys(fn (array $field, string $key) => [$key => trim((string) Arr::get($this->values, $this->field($key)))])->all());

        $this->dispatch('toast', message: 'Settings saved');
    }

    protected function field(string $key): string
    {
        return str_replace('.', '__', $key);
    }
};
