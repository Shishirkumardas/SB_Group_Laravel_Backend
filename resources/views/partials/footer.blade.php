<footer class="bg-[#004F2A] text-white py-8">
    <div class="container mx-auto px-4 grid grid-cols-1 md:grid-cols-4 gap-6">
        <div>
            <h4 class="font-bold">About SB Group</h4>
            <p class="text-sm mt-2">A leading Bangladeshi conglomerate with presence in healthcare, hospitality, housing and more.</p>
        </div>
        <div>
            <h4 class="font-bold">Sister Concerns</h4>
            <ul class="mt-2 text-sm">
                @foreach(\App\Models\SisterConcern::take(5)->get() as $sc)
                    <li>{{ $sc->name }}</li>
                @endforeach
            </ul>
        </div>
        <div>
            <h4 class="font-bold">Industries</h4>
            <ul class="mt-2 text-sm">
                <li>Healthcare</li>
                <li>Education</li>
                <li>Housing</li>
                <li>Hospitality</li>
            </ul>
        </div>
        <div>
            <h4 class="font-bold">Contact</h4>
            <p class="text-sm mt-2">Road No: 1/A, House No: 20, Block: J, Baridhara, Dhaka – 1212</p>
            <p class="text-sm">Email: njbd0001@gmail.com</p>
        </div>
    </div>
    <div class="container mx-auto px-4 mt-6 text-center text-sm">© {{ date('Y') }} SB Group. All rights reserved.</div>
</footer>
