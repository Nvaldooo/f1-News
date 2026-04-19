<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>F1 Hub Analytics</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f3f4f6; }
        .bg-f1 { background-color: #15151e; }
    </style>
</head>
<body class="p-4 md:p-8">
    <div class="max-w-7xl mx-auto">
        
        <div class="bg-f1 p-6 rounded-2xl shadow-xl mb-8 flex justify-between items-center border-b-4 border-red-600">
            <h1 class="text-2xl font-extrabold text-white italic tracking-tighter">F1 <span class="text-red-600">HUB</span> ANALYTICS</h1>
            <span class="text-gray-400 text-xs font-bold tracking-widest uppercase">Mercedes Focus | 2026</span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <div class="lg:col-span-2 space-y-10">
                <section>
                    <h2 class="text-xl font-bold text-gray-800 flex items-center mb-4">
                        <span class="w-1.5 h-6 bg-red-600 mr-2 rounded-full"></span> Driver Standings
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($standings as $s)
                        @php
                            $team = $s['Constructors'][0]['name'] ?? '';
                            $color = match(true) {
                                str_contains($team, 'Mercedes') => 'bg-[#00D2BE]',
                                str_contains($team, 'Ferrari') => 'bg-[#E10600]',
                                str_contains($team, 'Red Bull') => 'bg-[#0600EF]',
                                str_contains($team, 'McLaren') => 'bg-[#FF9800]',
                                str_contains($team, 'Aston Martin') => 'bg-[#006F62]',
                                default => 'bg-gray-800',
                            };
                            // Mapping Bendera (Contoh beberapa negara F1)
                            $nat = $s['Driver']['nationality'];
                            $flag = match($nat) {
                                'British' => 'gb', 'German' => 'de', 'Monegasque' => 'mc', 
                                'Dutch' => 'nl', 'Spanish' => 'es', 'Italian' => 'it',
                                'Australian' => 'au', 'French' => 'fr', default => 'un'
                            };
                        @endphp
                        <div class="bg-white p-4 rounded-xl shadow-sm border flex items-center hover:scale-[1.02] transition-transform">
                            <div class="w-12 h-12 {{ $color }} rounded-full flex items-center justify-center text-white font-bold shrink-0 shadow-inner">
                                {{ substr($s['Driver']['givenName'], 0, 1) }}{{ substr($s['Driver']['familyName'], 0, 1) }}
                            </div>
                            <div class="ml-4 flex-grow">
                                <div class="flex justify-between">
                                    <h3 class="font-bold text-sm text-gray-900">{{ $s['Driver']['givenName'] }} {{ $s['Driver']['familyName'] }}</h3>
                                    <img src="https://flagcdn.com/w20/{{ $flag }}.png" class="h-3 my-auto opacity-80" alt="flag">
                                </div>
                                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-tighter">{{ $team }} | {{ $s['points'] }} PTS</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </section>

                <section>
                    <h2 class="text-xl font-bold text-gray-800 flex items-center mb-4">
                        <span class="w-1.5 h-6 bg-orange-500 mr-2 rounded-full"></span> Team Standings
                    </h2>
                    <div class="bg-white rounded-xl shadow-sm overflow-hidden border">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-gray-50 border-b text-gray-500 font-bold uppercase text-[10px]">
                                <tr>
                                    <th class="px-4 py-3">Pos</th>
                                    <th class="px-4 py-3">Constructor</th>
                                    <th class="px-4 py-3 text-right">Points</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                                @foreach($constructors as $c)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-4 py-3 font-bold text-gray-400">#{{ $c['position'] }}</td>
                                    <td class="px-4 py-3 font-bold text-gray-800">{{ $c['Constructor']['name'] }}</td>
                                    <td class="px-4 py-3 text-right font-black text-red-600">{{ $c['points'] }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </section>
            </div>

            <div class="space-y-4">
                <h2 class="text-xl font-bold text-gray-800 flex items-center">
                    <span class="w-1.5 h-6 bg-blue-600 mr-2 rounded-full"></span> Schedule
                </h2>
                <div class="bg-white p-4 rounded-xl shadow-sm border divide-y">
                    @foreach($races as $r)
                    <div class="py-3 flex items-center group">
                        <div class="bg-f1 text-white text-[10px] font-bold p-1.5 rounded min-w-[45px] text-center mr-3 group-hover:bg-red-600 transition">
                            {{ date('d M', strtotime($r['date'])) }}
                        </div>
                        <div>
                            <h4 class="text-xs font-bold text-gray-800">{{ $r['raceName'] }}</h4>
                            <p class="text-[9px] text-gray-500 uppercase tracking-tighter">{{ $r['Circuit']['Location']['locality'] }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>
</body>
</html>