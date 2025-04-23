@extends('layouts.app')

@section('content')
    <div class="mt-14 mx-8 p-6 w-[95%] shadow-sm bg-white overflow-hidden rounded-xl">
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-2xl font-semibold text-purple-600 dark:text-white">Frequently Asked Questions</h2>
            @can('donate blood')
                <a href="/donate"
                   class="inline-block px-6 py-2 bg-purple-600 hover:bg-purple-700 text-white font-semibold rounded-lg shadow-md transition duration-300 ease-in-out md:block">
                    Donate Now
                </a>
            @endcan
        </div>

        <x-faq-item title="Who can donate blood?">
            Generally, healthy individuals between the ages of 16 and 65 (varies by country) can donate
            blood. Donors must meet a minimum weight requirement of 50 kg (110 lbs) and pass a basic health
            screening, ensuring they have no infections, anemia, or recent surgeries.
        </x-faq-item>

        <x-faq-item title="How often can I donate blood?">
            The frequency of blood donation depends on the type of donation. Whole blood can be donated
            every 8 weeks (56 days), while platelet donation can be done every 7 days, up to 24 times a
            year. Plasma donation is allowed every 28 days, up to 13 times a year.
        </x-faq-item>

        <x-faq-item title="Is blood donation safe?">
            Yes, donating blood is completely safe. The process is conducted using sterile, disposable
            equipment, which eliminates the risk of infections. Medical professionals oversee the donation
            to ensure the donor’s well-being throughout the procedure.
        </x-faq-item>

        <x-faq-item title="How long does blood donation take?">
            The actual blood donation takes about 10–15 minutes, but the entire process, including
            registration, a quick health screening, and rest time after donation, takes approximately 45–60
            minutes.
        </x-faq-item>

        <x-faq-item title="What should I do before and after donating blood?">
            Before donating, it is important to drink plenty of water, eat a light, healthy meal (avoiding
            fatty foods), and get enough sleep. After donating, donors should rest for 10–15 minutes, stay
            hydrated, and avoid heavy exercise for the next 24 hours to ensure a smooth recovery.
        </x-faq-item>

        <x-faq-item title="Can I donate blood if I have a medical condition?">
            It depends on the condition. Certain medical conditions like diabetes or high blood pressure may
            not prevent you from donating, as long as they are under control. Conditions like active infections,
            hepatitis, or recent surgery may disqualify you from donating blood.
        </x-faq-item>

    </div>
@endsection
