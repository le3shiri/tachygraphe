<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\Faq;
use App\Models\Service;
use App\Models\Contact;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function home()
    {
        $services = Service::where('active', true)->orderBy('order')->get();
        $faqs     = Faq::where('active', true)->orderBy('order')->take(6)->get();
        return view('public.home', compact('services', 'faqs'));
    }

    public function about()     { return view('public.about'); }
    public function services()  { return view('public.services', ['services' => Service::where('active', true)->orderBy('order')->get()]); }
    public function equipment() { return view('public.equipment'); }
    public function accreditations() { return view('public.accreditations'); }
    public function iso17020()  { return view('public.iso17020'); }
    public function gallery()   { return view('public.gallery'); }
    public function faq()       { return view('public.faq', ['faqs' => Faq::where('active', true)->orderBy('order')->get()]); }

    public function blog()
    {
        $posts = BlogPost::where('published', true)->latest('published_at')->paginate(9);
        return view('public.blog', compact('posts'));
    }

    public function blogPost(string $slug)
    {
        $post  = BlogPost::where('slug', $slug)->where('published', true)->firstOrFail();
        $recent = BlogPost::where('published', true)->where('id', '!=', $post->id)->latest('published_at')->take(3)->get();
        return view('public.blog-post', compact('post', 'recent'));
    }

    public function contact()
    {
        return view('public.contact');
    }

    public function contactStore(Request $request)
    {
        $data = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'nullable|email|max:255',
            'phone'   => 'nullable|string|max:20',
            'company' => 'nullable|string|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|min:10',
        ]);
        Contact::create($data);
        return redirect()->route('contact')->with('success', 'Votre message a été envoyé avec succès. Nous vous répondrons dans les plus brefs délais.');
    }

    public function appointment()
    {
        $services = Service::where('active', true)->orderBy('order')->get();
        return view('public.appointment', compact('services'));
    }

    public function appointmentStore(Request $request)
    {
        $data = $request->validate([
            'name'       => 'required|string|max:255',
            'company'    => 'nullable|string|max:255',
            'phone'      => 'required|string|max:20',
            'email'      => 'nullable|email|max:255',
            'plate'      => 'nullable|string|max:20',
            'service_id' => 'nullable|exists:services,id',
            'date'       => 'required|date|after:today',
            'notes'      => 'nullable|string',
        ]);

        // Create/find client
        $client = \App\Models\Client::firstOrCreate(
            ['phone' => $data['phone']],
            ['contact_name' => $data['name'], 'company' => $data['company'] ?? null, 'email' => $data['email'] ?? null]
        );

        // Create appointment
        \App\Models\Appointment::create([
            'client_id'    => $client->id,
            'service_id'   => $data['service_id'] ?? null,
            'scheduled_at' => $data['date'],
            'status'       => 'planifie',
            'notes'        => ($data['plate'] ? 'Immatriculation: '.$data['plate']."\n" : '') . ($data['notes'] ?? ''),
        ]);

        return redirect()->route('appointment')->with('success', 'Votre demande de rendez-vous a été reçue. Nous vous confirmerons dans les plus brefs délais.');
    }
}
