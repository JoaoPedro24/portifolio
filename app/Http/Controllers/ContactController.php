<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactRequest;
use App\Mail\ContactReceived;
use App\Models\ContactMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function __invoke(StoreContactRequest $request): JsonResponse
    {
        $data = $request->validated();

        if (empty($data['website'])) {
            // Em hospedagens sem disco persistente (Vercel) a mensagem só é enviada por e-mail.
            $message = new ContactMessage($data);
            $message->created_at = now();

            if (config('contact.store')) {
                $message->save();
            }

            Mail::to(config('portfolio.email'))->queue(new ContactReceived($message));
        }

        return response()->json(['message' => __('Obrigado pelo contato! Vou responder em breve.')], 201);
    }
}
