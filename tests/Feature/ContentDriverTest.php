<?php

use Filament\Panel;
use Illuminate\Database\Connection;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Database\Query\Grammars\PostgresGrammar;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use LaraZeus\SpatieTranslatable\SpatieTranslatableContentDriver;
use LaraZeus\SpatieTranslatable\SpatieTranslatablePlugin;
use Tests\Fixtures\Models\DriverCustomTranslatablePost;
use Tests\Fixtures\Models\DriverPlainPost;
use Tests\Fixtures\Models\DriverTranslatablePost;

beforeEach(function () {
    Schema::create('driver_posts', function (Blueprint $table) {
        $table->id();
        $table->json('title')->nullable();
        $table->string('slug')->nullable();
        $table->timestamps();
    });

    Schema::create('driver_plain_posts', function (Blueprint $table) {
        $table->id();
        $table->string('title')->nullable();
        $table->timestamps();
    });
});

it('checks whether an attribute is translatable', function () {
    $driver = new SpatieTranslatableContentDriver('en');

    expect($driver->isAttributeTranslatable(DriverTranslatablePost::class, 'title'))->toBeTrue()
        ->and($driver->isAttributeTranslatable(DriverTranslatablePost::class, 'slug'))->toBeFalse()
        ->and($driver->isAttributeTranslatable(DriverPlainPost::class, 'title'))->toBeFalse();
});

it('makes, sets locale on, and updates translatable and plain records', function () {
    $driver = new SpatieTranslatableContentDriver('ar');

    /** @var DriverTranslatablePost $record */
    $record = $driver->makeRecord(DriverTranslatablePost::class, [
        'title' => 'مرحبا',
        'slug' => 'hello',
    ]);

    expect($record->getLocale())->toBe('ar')
        ->and($record->getTranslation('title', 'ar'))->toBe('مرحبا')
        ->and($record->slug)->toBe('hello');

    $record->save();

    $plain = $driver->makeRecord(DriverPlainPost::class, ['title' => 'Plain']);
    expect($driver->setRecordLocale($plain))->toBe($plain);

    $driver->setRecordLocale($record);
    expect($record->getLocale())->toBe('ar');

    $driver->updateRecord($record, [
        'title' => 'تحديث',
        'slug' => 'updated',
    ]);

    expect($record->refresh()->getTranslation('title', 'ar'))->toBe('تحديث')
        ->and($record->slug)->toBe('updated');
});

it('gets record attributes to array respecting plugin useFallbackLocale', function () {
    $record = DriverTranslatablePost::create([
        'title' => ['en' => 'English Only'],
        'slug' => 'english-only',
    ]);

    $panel = Panel::make()
        ->id('driver-test')
        ->default()
        ->plugin(SpatieTranslatablePlugin::make()->useFallbackLocale(false));

    filament()->registerPanel($panel);
    filament()->setCurrentPanel($panel);

    $driver = new SpatieTranslatableContentDriver('ar');

    expect($driver->getRecordAttributesToArray($record)['title'])->toBe('');

    $panelWithFallback = Panel::make()
        ->id('driver-fallback-test')
        ->default()
        ->plugin(SpatieTranslatablePlugin::make()->useFallbackLocale(true));

    filament()->registerPanel($panelWithFallback);
    filament()->setCurrentPanel($panelWithFallback);

    expect($driver->getRecordAttributesToArray($record)['title'])->toBe('English Only');

    $panelWithoutPlugin = Panel::make()
        ->id('driver-no-plugin-test')
        ->default();

    filament()->registerPanel($panelWithoutPlugin);
    filament()->setCurrentPanel($panelWithoutPlugin);

    expect($driver->getRecordAttributesToArray($record)['title'])->toBe('');

    $plain = DriverPlainPost::create(['title' => 'Plain']);
    expect($driver->getRecordAttributesToArray($plain)['title'])->toBe('Plain');

    $custom = new DriverCustomTranslatablePost(['title' => 'Custom']);
    expect($driver->getRecordAttributesToArray($custom)['title'])->toBe('Custom');
});

it('applies search constraints for sqlite and pgsql drivers', function () {
    $driver = new SpatieTranslatableContentDriver('en');

    DriverTranslatablePost::create(['title' => ['en' => 'Find Me', 'ar' => 'لا']]);
    DriverTranslatablePost::create(['title' => ['en' => 'Other', 'ar' => 'نعم']]);

    $results = $driver->applySearchConstraintToQuery(
        DriverTranslatablePost::query(),
        'title',
        'Find',
        'where',
    )->get();

    expect($results)->toHaveCount(1);

    $connection = Mockery::mock(Connection::class);
    $connection->shouldReceive('getDriverName')->andReturn('pgsql');
    $grammar = new PostgresGrammar($connection);
    $connection->shouldReceive('getQueryGrammar')->andReturn($grammar);
    $connection->shouldReceive('getConfig')->andReturn(null);

    $baseQuery = Mockery::mock(QueryBuilder::class);
    $baseQuery->shouldReceive('getGrammar')->andReturn($grammar);

    $query = Mockery::mock(Builder::class);
    $query->shouldReceive('getConnection')->andReturn($connection);
    $query->shouldReceive('getQuery')->andReturn($baseQuery);
    $query->shouldReceive('whereRaw')->once()->with(
        Mockery::on(fn (string $sql): bool => str_contains($sql, "->>'en'") && str_contains($sql, 'lower(case when 1 = 1 then ? else')),
        ['%test%'],
        'and'
    )->andReturnSelf();

    expect($driver->applySearchConstraintToQuery($query, 'title', 'test', 'where'))->toBe($query);
});
