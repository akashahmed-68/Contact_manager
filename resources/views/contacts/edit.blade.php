<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Contact') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form method="POST" action="{{ route('contacts.update', $contact) }}">
                        @csrf
                        @method('PUT')

                        <!-- Name -->
                        <div>
                            <x-input-label for="name" :value="__('Name')" />
                            <x-text-input id="name" name="name" type="text" class="block mt-1 w-full" :value="old('name', $contact->name)" required autofocus />
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>

                        <!-- Email -->
                        <div class="mt-4">
                            <x-input-label for="email" :value="__('Email')" />
                            <x-text-input id="email" name="email" type="email" class="block mt-1 w-full" :value="old('email', $contact->email)" />
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>

                        <!-- Phone -->
                        <div class="mt-4">
                            <x-input-label for="phone" :value="__('Phone')" />
                            <x-text-input id="phone" name="phone" type="text" class="block mt-1 w-full" :value="old('phone', $contact->phone)" />
                            <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                        </div>

                        <!-- Facebook -->
                        <div class="mt-4">
                            <x-input-label for="facebook" :value="__('Facebook')" />
                            <x-text-input id="facebook" name="facebook" type="text" class="block mt-1 w-full" :value="old('facebook', $contact->facebook)" />
                            <x-input-error :messages="$errors->get('facebook')" class="mt-2" />
                        </div>

                        <!-- LinkedIn -->
                        <div class="mt-4">
                            <x-input-label for="linkedin" :value="__('LinkedIn')" />
                            <x-text-input id="linkedin" name="linkedin" type="text" class="block mt-1 w-full" :value="old('linkedin', $contact->linkedin)" />
                            <x-input-error :messages="$errors->get('linkedin')" class="mt-2" />
                        </div>

                        <!-- Twitter -->
                        <div class="mt-4">
                            <x-input-label for="twitter" :value="__('Twitter')" />
                            <x-text-input id="twitter" name="twitter" type="text" class="block mt-1 w-full" :value="old('twitter', $contact->twitter)" />
                            <x-input-error :messages="$errors->get('twitter')" class="mt-2" />
                        </div>

                        <!-- Website -->
                        <div class="mt-4">
                            <x-input-label for="website" :value="__('Website')" />
                            <x-text-input id="website" name="website" type="text" class="block mt-1 w-full" :value="old('website', $contact->website)" />
                            <x-input-error :messages="$errors->get('website')" class="mt-2" />
                        </div>

                        <!-- Actions -->
                        <div class="flex items-center gap-4 mt-6">
                            <x-primary-button>
                                {{ __('Update Contact') }}
                            </x-primary-button>

                            <a href="{{ route('contacts.show', $contact) }}">
                                <x-secondary-button type="button">
                                    {{ __('Cancel') }}
                                </x-secondary-button>
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
