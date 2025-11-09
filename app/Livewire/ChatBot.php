<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Http;
use Livewire\Component;
use League\CommonMark\CommonMarkConverter;

class ChatBot extends Component
{
    public $input = '';
    public $imageUrl = '';
    public $response = '';

    public function sendMessage()
    {
        if (trim($this->input) === '' && trim($this->imageUrl) === '') {
            $this->response = 'Por favor, ingresa texto o una imagen.';
            return;
        }

        $this->response = '⏳ Procesando...';

        // Gemma no permite "system", así que todo el contexto va en el mensaje del usuario
        $messages = [
            [
                'role' => 'user',
                'content' => [
                    [
                        'type' => 'text',
                        'text' => "Eres un experto en desarrollo web con Laravel 12. 
                                  Responde siempre relacionando tus explicaciones con PHP, Laravel 
                                  y buenas prácticas de desarrollo web.\n\nPregunta del usuario: {$this->input}"
                    ]
                ]
            ]
        ];

        // ✅ Añadir imagen si se proporciona
        if (!empty($this->imageUrl)) {
            $messages[0]['content'][] = [
                'type' => 'image_url',
                'image_url' => ['url' => $this->imageUrl]
            ];
        }

        // ✅ Armar el payload
        $payload = [
            'model' => 'google/gemma-3-4b-it:free',
            'messages' => $messages,
            'max_output_tokens' => 200,
        ];

        // ✅ Llamada a OpenRouter
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . env('OPENROUTER_API_KEY'),
            'Content-Type' => 'application/json',
            'HTTP-Referer' => url('/'),
            'X-Title' => 'Laravel Chat Demo',
        ])
        ->timeout(200)
        ->post('https://openrouter.ai/api/v1/chat/completions', $payload);

        $data = $response->json();

        // dd($data); // Puedes descomentar si quieres ver el JSON completo
        $converter = new CommonMarkConverter();
        // ✅ Mostrar la respuesta del modelo
        $respuestaDeIA = $data['choices'][0]['message']['content']
            ?? ($data['error']['message'] ?? '❌ Error al obtener respuesta.');

        $converter = new CommonMarkConverter();
        $this->response = $converter->convert($respuestaDeIA)->getContent();
    }

    public function render()
    {
        return view('livewire.chat-bot');
    }
}
