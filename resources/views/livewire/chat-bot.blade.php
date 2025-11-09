<div class="p-6 rounded-2xl shadow-md w-full max-w-2xl mx-auto mt-10 dark:text-white">
    <h1 class="text-2xl font-semibold mb-6 text-center">
        🤖 Chat para aprender Laravel
    </h1>

    <div class="space-y-4">
        <textarea 
          wire:model="input"
          wire:keydown.enter="sendMessage"
          wire:loading.attr="disabled"
          rows="3"
          class="w-full border focus:border-blue-500 focus:ring focus:ring-blue-100 rounded-lg border-black dark:border-blue-700"
          placeholder="Escribe tu mensaje y presiona Enter...">
        </textarea>

        {{-- <input 
            type="text"
            wire:model="imageUrl"
            class="w-full border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-100 rounded-lg p-3"
            placeholder="URL de una imagen (opcional)"> --}}
        
                <div class="text-right dark:bg-gray-500 dark:text-white">
                    <button 
                        wire:click="sendMessage"
                        wire:loading.attr="disabled"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-5 py-2 rounded-lg transition disabled:opacity-50 dark:text-white">
                        <span wire:loading.remove class="text-black dark:text-white">Enviar</span>

                      <span wire:loading class="flex items-center justify-center gap-2 text-black dark:text-white">
                          <span class="loading-text dark:text-white"></span>
                          <span class="loading-dots dark:text-white"><span></span><span></span><span></span></span>
                      </span>


            </button>
        </div>

        @if($response)
            <div class="mt-6 bg-white dark:bg-gray-800 borde rounded-2xl p-6 shadow-sm">
                <div class="flex items-center mb-4">
                    <span class="text-2xl">💬</span>
                    <strong class="ml-2 text-gray-90 text-lg">Respuesta de gemma-3-4b</strong>
                </div>

                <!-- Contenido formateado -->
                <div class="prose dark:prose-invert max-w-none leading-relaxed">
                    {!! $response !!}
                </div>
            </div>
        @endif


    </div>
<style>
    .prose {
    line-height: 1.7;
    color: #1a1a1a;
    }

    .dark .prose {
    color: #f3f4f6;
    }

    .prose p {
    margin-bottom: 1rem;
    }

    .prose ul {
    list-style-type: disc;
    margin-left: 1.5rem;
    margin-bottom: 1rem;
    }

    .prose li {
    margin-bottom: 0.5rem;
    }

    .prose code {
    background: #f3f4f6;
    color: #111827;
    padding: 0.2rem 0.4rem;
    border-radius: 0.3rem;
    font-family: monospace;
    }

    .dark .prose code {
    background: #1f2937;
    color: #e5e7eb;
    }

    .prose pre {
    background: #1e293b;
    color: #e2e8f0;
    padding: 1rem;
    border-radius: 0.5rem;
    overflow-x: auto;
    margin-bottom: 1rem;
    }
    /* Animación de puntos */
.loading-dots span {
  display: inline-block;
  width: 6px;
  height: 6px;
  margin-left: 2px;
  background-color: currentColor;
  border-radius: 50%;
  animation: bounce 1.4s infinite both;
}

.loading-dots span:nth-child(1) {
  animation-delay: -0.32s;
}
.loading-dots span:nth-child(2) {
  animation-delay: -0.16s;
}

@keyframes bounce {
  0%, 80%, 100% {
    transform: scale(0);
  }
  40% {
    transform: scale(1);
  }
}
/* Dots animados (igual que antes) */
.loading-dots span {
  display: inline-block;
  width: 6px;
  height: 6px;
  margin-left: 2px;
  background-color: currentColor;
  border-radius: 50%;
  animation: bounce 1.4s infinite both;
}
.loading-dots span:nth-child(1) { animation-delay: -0.32s; }
.loading-dots span:nth-child(2) { animation-delay: -0.16s; }
@keyframes bounce {
  0%, 80%, 100% { transform: scale(0); }
  40% { transform: scale(1); }
}

/* 🌀 Texto que cambia */
.loading-text::after {
  content: "Procesando...";
  animation: loadingText 20s infinite;
}

@keyframes loadingText {
  0%, 25% {
    content: "Procesando...";
  }
  26%, 50% {
    content: "Analizando tu pregunta...";
  }
  51%, 75% {
    content: "Generando tu respuesta...";
  }
  76%, 100% {
    content: "Ajustando detalles...";
  }
}

</style>
</div>
