<?php
require_once __DIR__ . '/includes/config.php';

if (!isInstalled()) {
    header('Location: setup.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= APP_NAME ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="icon" href="/favicon.ico">
    <style>
        .numpad-btn {
            transition: all 0.15s ease;
        }
        .numpad-btn:active {
            transform: scale(0.95);
        }
        .fade-in {
            animation: fadeIn 0.3s ease;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .copied {
            animation: copied 0.5s ease;
        }
        @keyframes copied {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900">
    <div class="min-h-screen flex flex-col">
        <!-- Header -->
        <header class="bg-white/10 backdrop-blur-lg border-b border-white/10">
            <div class="max-w-4xl mx-auto px-4 py-4 flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-green-500 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                        </svg>
                    </div>
                    <h1 class="text-xl font-bold text-white">WhatsApp Link Generator</h1>
                </div>
                <a href="/admin/" class="text-white/60 hover:text-white transition text-sm flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    Admin
                </a>
            </div>
        </header>

        <!-- Main Content -->
        <main class="flex-1 flex items-center justify-center p-4 py-8">
            <div class="w-full max-w-xl">
                <div class="bg-white/10 backdrop-blur-xl rounded-3xl border border-white/20 shadow-2xl overflow-hidden">
                    <div class="p-6 md:p-8">
                        <!-- Phone Input -->
                        <div class="mb-6">
                            <label class="block text-white/80 text-sm font-medium mb-3">Phone Number</label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-white/40">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                    </svg>
                                </span>
                                <input type="tel" id="phone"
                                    class="w-full bg-white/10 border border-white/20 rounded-xl pl-12 pr-4 py-4 text-white text-lg placeholder-white/30 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition"
                                    placeholder="Enter phone number with country code">
                            </div>
                        </div>

                        <!-- Virtual Numpad -->
                        <div class="mb-6">
                            <div class="grid grid-cols-4 gap-2">
                                <button type="button" class="numpad-btn bg-white/10 hover:bg-white/20 text-white text-xl font-semibold py-4 rounded-xl border border-white/10" data-num="1">1</button>
                                <button type="button" class="numpad-btn bg-white/10 hover:bg-white/20 text-white text-xl font-semibold py-4 rounded-xl border border-white/10" data-num="2">2</button>
                                <button type="button" class="numpad-btn bg-white/10 hover:bg-white/20 text-white text-xl font-semibold py-4 rounded-xl border border-white/10" data-num="3">3</button>
                                <button type="button" class="numpad-btn bg-white/10 hover:bg-white/20 text-white text-xl font-semibold py-4 rounded-xl border border-white/10" data-num="+">+</button>
                                <button type="button" class="numpad-btn bg-white/10 hover:bg-white/20 text-white text-xl font-semibold py-4 rounded-xl border border-white/10" data-num="4">4</button>
                                <button type="button" class="numpad-btn bg-white/10 hover:bg-white/20 text-white text-xl font-semibold py-4 rounded-xl border border-white/10" data-num="5">5</button>
                                <button type="button" class="numpad-btn bg-white/10 hover:bg-white/20 text-white text-xl font-semibold py-4 rounded-xl border border-white/10" data-num="6">6</button>
                                <button type="button" class="numpad-btn bg-red-500/20 hover:bg-red-500/30 text-red-400 text-xl font-semibold py-4 rounded-xl border border-red-500/20" data-action="backspace">
                                    <svg class="w-6 h-6 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2M3 12l6.414 6.414a2 2 0 001.414.586H19a2 2 0 002-2V7a2 2 0 00-2-2h-8.172a2 2 0 00-1.414.586L3 12z"></path>
                                    </svg>
                                </button>
                                <button type="button" class="numpad-btn bg-white/10 hover:bg-white/20 text-white text-xl font-semibold py-4 rounded-xl border border-white/10" data-num="7">7</button>
                                <button type="button" class="numpad-btn bg-white/10 hover:bg-white/20 text-white text-xl font-semibold py-4 rounded-xl border border-white/10" data-num="8">8</button>
                                <button type="button" class="numpad-btn bg-white/10 hover:bg-white/20 text-white text-xl font-semibold py-4 rounded-xl border border-white/10" data-num="9">9</button>
                                <button type="button" class="numpad-btn bg-red-500/20 hover:bg-red-500/30 text-red-400 text-sm font-semibold py-4 rounded-xl border border-red-500/20" data-action="clear">Clear</button>
                                <button type="button" class="numpad-btn col-span-2 bg-white/10 hover:bg-white/20 text-white text-xl font-semibold py-4 rounded-xl border border-white/10" data-num="0">0</button>
                                <button type="button" class="numpad-btn col-span-2 bg-white/10 hover:bg-white/20 text-white text-xl font-semibold py-4 rounded-xl border border-white/10" data-num="*">*</button>
                            </div>
                        </div>

                        <!-- Message Input -->
                        <div class="mb-6">
                            <div class="flex justify-between items-center mb-3">
                                <label class="text-white/80 text-sm font-medium">Message (optional)</label>
                                <span id="charCount" class="text-white/40 text-xs">0 characters</span>
                            </div>
                            <textarea id="message" rows="3"
                                class="w-full bg-white/10 border border-white/20 rounded-xl px-4 py-3 text-white placeholder-white/30 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition resize-none"
                                placeholder="Enter your message..."></textarea>
                        </div>

                        <!-- Generated Link Preview -->
                        <div id="linkPreview" class="mb-6 hidden fade-in">
                            <label class="block text-white/80 text-sm font-medium mb-3">Generated Link</label>
                            <div class="bg-black/30 rounded-xl p-4 border border-white/10">
                                <p id="generatedLink" class="text-green-400 text-sm break-all font-mono"></p>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="grid grid-cols-2 gap-3">
                            <button id="copyBtn" type="button"
                                class="flex items-center justify-center gap-2 bg-white/10 hover:bg-white/20 text-white font-semibold py-4 rounded-xl border border-white/20 transition disabled:opacity-50 disabled:cursor-not-allowed"
                                disabled>
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3"></path>
                                </svg>
                                <span id="copyText">Copy Link</span>
                            </button>
                            <a id="openBtn" href="#" target="_blank"
                                class="flex items-center justify-center gap-2 bg-green-500 hover:bg-green-600 text-white font-semibold py-4 rounded-xl transition pointer-events-none opacity-50">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                                </svg>
                                Open WhatsApp
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Status Message -->
                <div id="statusMessage" class="mt-4 text-center text-sm hidden fade-in"></div>
            </div>
        </main>

        <!-- Footer -->
        <footer class="py-4 text-center text-white/30 text-sm">
            <p>WhatsApp Link Generator</p>
        </footer>
    </div>

    <script src="/js/app.js"></script>
</body>
</html>
