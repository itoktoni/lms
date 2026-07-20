<?php /** @var App\Models\ContentType $model */ ?>

<x-layouts::app>
    <x-breadcrumb :items="[['url' => moduleRoute('getTable'), 'label' => 'Types'], ['url' => '', 'label' => isset($model) && $model->exists ? 'Update' : 'Create']]" />

    <x-form :model="$model">
        <x-card label="Types">
            @bind($model ?? null)
                <x-input col="6" name="name" />
                <x-input col="6" name="slug" />
                <x-input col="6" name="description" type="textarea" />
                <x-select col="6" name="is_active" :options="['1' => 'Active', '0' => 'Inactive']"/>
                <x-input col="6" name="menu_position" type="number" />
                <x-input col="6" name="menu_icon" />
            @endbind
        </x-card>

        <x-action :model="$model" :action="['save']"/>
    </x-form>
</x-layouts::app>