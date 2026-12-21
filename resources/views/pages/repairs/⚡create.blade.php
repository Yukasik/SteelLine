<?php

use App\Models\Equipment;
use App\Models\Repair;
use App\Models\Status;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Заявка на ремонт')] class extends Component {
    public string $workshop = '';
    public string $equipment = '';
    public string $inventory = '';
    public string $priority = Repair::PRIORITIES[0];
    public string $date = '';
    public string $description = '';

    public function updatedWorkshop(): void
    {
        $this->equipment = '';
        $this->inventory = '';
    }

    public function updatedEquipment(string $value): void
    {
        $found = Equipment::where('workshop', $this->workshop)
            ->where('name', $value)
            ->first();

        if ($found) {
            $this->inventory = $found->inventory;
        }
    }

    #[Computed]
    public function availableEquipment()
    {
        if ($this->workshop === '') {
            return collect();
        }

        return Equipment::where('workshop', $this->workshop)->orderBy('name')->get();
    }

    protected function rules(): array
    {
        return [
            'workshop' => ['required', Rule::in(Repair::WORKSHOPS)],
            'equipment' => [
                'required',
                Rule::exists('equipment', 'name')->where('workshop', $this->workshop),
            ],
            'inventory' => ['required', 'regex:/^\d{6}$/'],
            'priority' => ['required', Rule::in(Repair::PRIORITIES)],
            'date' => ['required', 'date', 'after_or_equal:today'],
            'description' => ['required', 'string', 'min:10', 'max:1000'],
        ];
    }

    public function save(): void
    {
        $data = $this->validate();

        $data['status_id'] = Status::where('title', Status::NEW)->value('id');

        auth()->user()->repairs()->create($data);

        session()->flash('success', 'Заявка на ремонт отправлена. Статус заявки — «новая».');

        $this->redirectRoute('repairs.index', navigate: true);
    }
};
?>

<section class="mx-auto w-full max-w-2xl">
    <flux:heading size="xl" level="1">
        Заявка на ремонт
    </flux:heading>

    <flux:subheading class="mb-6">
        Опишите неисправность — главный механик примет заявку в работу.
    </flux:subheading>

    <form wire:submit="save" class="grid gap-6 sm:grid-cols-2">
        <flux:select wire:model.live="workshop" label="Цех" required>
            <flux:select.option value="">Выберите цех</flux:select.option>

            @foreach (Repair::WORKSHOPS as $item)
            <flux:select.option :value="$item">
                {{ $item }}
            </flux:select.option>
            @endforeach
        </flux:select>

        <flux:select wire:model.live="equipment" label="Оборудование" required :disabled="$workshop === ''">
            <flux:select.option value="">
                {{ $workshop === '' ? 'Сначала выберите цех' : 'Выберите оборудование' }}
            </flux:select.option>

            @foreach ($this->availableEquipment as $item)
            <flux:select.option :value="$item->name">
                {{ $item->name }} (инв. № {{ $item->inventory }})
            </flux:select.option>
            @endforeach
        </flux:select>

        <flux:input
            x-data
            x-on:input="$el.value = $el.value.replace(/\D/g, '').slice(0, 6)"
            wire:model="inventory"
            label="Инвентарный номер"
            description="6 цифр с таблички на оборудовании"
            inputmode="numeric"
            pattern="\d{6}"
            maxlength="6"
            placeholder="004512"
            required />

        <flux:input
            wire:model="date"
            type="date"
            label="Желаемая дата ремонта"
            :min="now()->toDateString()"
            required />

        <div class="sm:col-span-2">
            <flux:radio.group wire:model="priority" label="Приоритет">
                @foreach (Repair::PRIORITIES as $item)
                <flux:radio :value="$item" :label="$item" />
                @endforeach
            </flux:radio.group>
        </div>

        <div class="sm:col-span-2">
            <flux:textarea
                wire:model="description"
                label="Описание неисправности"
                rows="3"
                required
                placeholder="Опишите, что сломалось и как проявляется неисправность" />
        </div>

        <div class="flex flex-col-reverse gap-3 sm:col-span-2 sm:flex-row sm:justify-end">
            <flux:button :href="route('repairs.index')" wire:navigate>
                Отмена
            </flux:button>

            <flux:button type="submit" variant="primary">
                Подать заявку
            </flux:button>
        </div>
    </form>
</section>