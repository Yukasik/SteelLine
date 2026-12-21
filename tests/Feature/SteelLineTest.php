<?php

use App\Models\Repair;
use App\Models\Status;
use App\Models\User;
use App\Models\Equipment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed();
    $this->admin = User::where('login', 'administrator')->first();
    $this->user = User::factory()->create(['login' => 'ivan']);
});


test('разграничение доступа', function () {
    $this->get('/repairs')->assertRedirect('/login');
    $this->get('/admin/repairs')->assertRedirect('/login');
    $this->actingAs($this->user)->get('/admin/repairs')->assertForbidden();
    $this->actingAs($this->admin)->get('/repairs')->assertForbidden();
    $this->actingAs($this->admin)->get('/repairs/create')->assertForbidden();
});

function makeRepair(User $user, array $attributes = []): Repair
{
    return $user->repairs()->create([
        'workshop' => Repair::WORKSHOPS[0],
        'equipment' => Repair::EQUIPMENT[0],
        'inventory' => '004512',
        'priority' => Repair::PRIORITIES[0],
        'date' => now()->addDay(),
        'description' => 'Течь в системе охлаждения',
        'status_id' => Status::where('title', Status::NEW)->value('id'),
        ...$attributes,
    ]);
}

test('отклонить заявку можно только с причиной, сотрудник её видит', function () {
    $repair = makeRepair($this->user);
    $rejected = Status::where('title', Status::REJECTED)->value('id');

    Livewire::actingAs($this->admin)->test('pages::admin.repairs')
        ->set("statusIds.{$repair->id}", $rejected)->call('save', $repair->id)
        ->assertHasErrors("comments.{$repair->id}");
    expect($repair->fresh()->status->title)->toBe('новая');

    Livewire::actingAs($this->admin)->test('pages::admin.repairs')
        ->set("statusIds.{$repair->id}", $rejected)->set("comments.{$repair->id}", 'Оборудование списано')
        ->call('save', $repair->id)->assertHasNoErrors();
    expect($repair->fresh()->status->title)->toBe('отклонена');

    $this->actingAs($this->user)->get('/repairs')->assertSee(['отклонена', 'Комментарий механика', 'Оборудование списано']);
});

test('статусы соответствуют ТЗ', function () {
    expect(Status::pluck('title')->all())
        ->toEqualCanonicalizing(['новая', 'в работе', 'выполнена', 'отклонена']);
});

test('создание заявки: проверка данных и статус «новая»', function () {
    Livewire::actingAs($this->user)->test('pages::repairs.create')
        ->assertSet('priority', 'плановый')
        ->set('workshop', '')
        ->set('equipment', '')
        ->set('inventory', '12ab')
        ->set('date', now()->subDay()->toDateString())
        ->set('description', 'коротко')
        ->call('save')
        ->assertHasErrors(['workshop', 'equipment', 'inventory', 'date', 'description']);

    $equipment = Equipment::where('workshop', Repair::WORKSHOPS[0])->first();

    Livewire::actingAs($this->user)->test('pages::repairs.create')
        ->set('workshop', $equipment->workshop)
        ->set('equipment', $equipment->name)
        ->set('inventory', $equipment->inventory)
        ->set('priority', 'срочный')
        ->set('date', now()->addDay()->toDateString())
        ->set('description', 'Сильная вибрация подшипника на валу')
        ->call('save')
        ->assertHasNoErrors()
        ->assertRedirect(route('repairs.index'));

    $repair = Repair::where('inventory', $equipment->inventory)->first();
    expect($repair)->not->toBeNull();
    expect($repair->status->title)->toBe('новая');
    expect($repair->user_id)->toBe($this->user->id);
});

test('сотрудник видит только свои заявки', function () {
    $otherUser = User::factory()->create(['login' => 'other']);

    makeRepair($this->user, ['inventory' => '111111']);
    makeRepair($otherUser, ['inventory' => '222222']);

    $this->actingAs($this->user)->get('/repairs')
        ->assertSee('111111')
        ->assertDontSee('222222');
});

test('администратор видит данные сотрудника и меняет статус', function () {
    $repair = makeRepair($this->user, ['inventory' => '333333']);
    $inProgressId = Status::where('title', 'в работе')->value('id');

    $this->actingAs($this->admin)->get('/admin/repairs')
        ->assertSee([$this->user->fullName(), $this->user->tel, $this->user->email, '333333']);

    Livewire::actingAs($this->admin)->test('pages::admin.repairs')
        ->set("statusIds.{$repair->id}", $inProgressId)
        ->set("comments.{$repair->id}", 'Бригада выехала')
        ->call('save', $repair->id)
        ->assertHasNoErrors();

    expect($repair->fresh()->status->title)->toBe('в работе');
    expect($repair->fresh()->comment)->toBe('Бригада выехала');
});

test('сотрудник не может вызвать сохранение статуса', function () {
    $repair = makeRepair($this->user);
    $inProgressId = Status::where('title', 'в работе')->value('id');

    Livewire::actingAs($this->user)->test('pages::admin.repairs')
        ->set("statusIds.{$repair->id}", $inProgressId)
        ->call('save', $repair->id)
        ->assertForbidden();

    expect($repair->fresh()->status->title)->toBe('новая');
});
