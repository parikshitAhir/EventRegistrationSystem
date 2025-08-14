<!-- resources/views/user/events/show.blade.php -->
<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $event->title }}
            </h2>
            <a href="{{ route('events.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 dark:bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-white dark:text-gray-800 uppercase tracking-widest hover:bg-gray-700 dark:hover:bg-white focus:bg-gray-700 dark:focus:bg-white active:bg-gray-900 dark:active:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                Back to Events
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    {{ session('error') }}
                </div>
            @endif

            <div class="py-12">
                <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">                  

                    <!-- Event Details Grid -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                        <div class="p-6">
                            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                                <!-- Event Info -->
                                <div class="lg:col-span-2">
                                    <div class="text-center mb-8">
                                        <h1 class="text-5xl font-bold text-gray-900 mb-2">{{ $event->title }}</h1>
                                        {{-- @if($isRegistered)
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                </svg>
                                                You are registered for this event
                                            </span>
                                        @endif --}}
                                    </div>
                                    @if($event->image)
                                        <img src="{{ asset('storage/' . $event->image) }}" alt="Event Image" class="mb-6" style="weight:300px; height: 300px; ">
                                    @endif
                                    <p class="text-gray-600 text-lg leading-relaxed mb-6">{{ $event->description }}</p>

                                    <!-- Event Details Cards -->
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                        <div class="bg-blue-50 p-4 rounded-lg">
                                            <div class="flex items-start">
                                                <svg class="w-6 h-6 text-blue-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                </svg>
                                                <div>
                                                    <div class="text-sm text-gray-500">Date</div>
                                                    <div class="font-semibold text-gray-900">{{ $event->formatted_date }}</div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="bg-green-50 p-4 rounded-lg">
                                            <div class="flex items-start">
                                                <svg class="w-6 h-6 text-green-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                                <div>
                                                    <div class="text-sm text-gray-500">Time</div>
                                                    <div class="font-semibold text-gray-900">{{ $event->formatted_time }}</div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="bg-purple-50 p-4 rounded-lg sm:col-span-2">
                                            <div class="flex items-start">
                                                <svg class="w-6 h-6 text-purple-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                </svg>
                                                <div>
                                                    <div class="text-sm text-gray-500">Location</div>
                                                    <div class="font-semibold text-gray-900">{{ $event->location }}</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Registration Panel -->
                                <div class="lg:col-span-1">
                                    <div class="bg-gray-50 rounded-lg p-6">
                                        <h4 class="text-lg font-semibold text-gray-900 mb-4">Event Registration</h4>
                                        
                                        <div class="space-y-3 mb-6">
                                            <div class="flex justify-between">
                                                <span class="text-gray-600">Participants:</span>
                                                <span class="font-semibold">{{ $event->participantCount() }}</span>
                                            </div>
                                            
                                            <div class="flex justify-between">
                                                <span class="text-gray-600">Status:</span>
                                                @if($event->isUpcoming())
                                                    <span class="text-green-600 font-semibold">Open for Registration</span>
                                                @else
                                                    <span class="text-red-600 font-semibold">Registration Closed</span>
                                                @endif
                                            </div>
                                        </div>

                                        <!-- Registration Actions -->
                                        @if($event->isUpcoming())
                                            @if($isRegistered)
                                                <form action="{{ route('events.unregister', $event) }}" method="POST" class="w-full">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" 
                                                            class="w-full inline-flex justify-center items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
                                                            onclick="return confirm('Are you sure you want to unregister from this event?')">
                                                        Unregister from Event
                                                    </button>
                                                </form>
                                                {{-- <p class="text-sm text-gray-500 mt-2 text-center">You can unregister anytime before the event</p> --}}
                                            @else
                                                <form action="{{ route('events.register', $event) }}" method="POST" class="w-full">
                                                    @csrf
                                                    <button type="submit" 
                                                            class="w-full inline-flex justify-center items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                                        Register for Event
                                                    </button>
                                                </form>
                                                <p class="text-sm text-gray-500 mt-2 text-center">Free registration • Instant confirmation</p>
                                            @endif
                                        @else
                                            <div class="w-full bg-gray-300 text-gray-600 font-bold py-3 px-4 rounded-lg text-center">
                                                Registration Closed
                                            </div>
                                            <p class="text-sm text-gray-500 mt-2 text-center">This event has already passed</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Additional Info -->
                    @if($event->isUpcoming())
                        <div class="bg-white bg-blue-50 border border-blue-200 rounded-lg p-4">
                            <div class="flex items-start">
                                <svg class="w-5 h-5 text-blue-600 mt-0.5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <div>
                                    <h4 class="text-sm font-semibold text-blue-900 mb-1">Important Information</h4>
                                    <ul class="text-sm text-blue-800 space-y-1">
                                        <li>• Please arrive 15 minutes before the scheduled time</li>
                                        <li>• Bring a valid ID for registration verification</li>
                                        <li>• You can unregister up until the event starts</li>
                                        @if($isRegistered)
                                            <li>• You will receive email notifications about any updates</li>
                                        @endif
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>