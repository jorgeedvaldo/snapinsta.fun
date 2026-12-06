<?php

namespace App\Http\Controllers;

use App\Services\InstagramService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use InvalidArgumentException;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DownloadController extends Controller
{
    public function __construct(private InstagramService $ig) {}

    public function extract(Request $request): JsonResponse
    {
        $request->validate(['url' => 'required|string|max:500']);

        try {
            return response()->json($this->ig->extract($request->string('url')));
        } catch (InvalidArgumentException $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        } catch (RuntimeException $e) {
            return response()->json(['error' => $e->getMessage()], $e->getCode() ?: 500);
        }
    }

    public function download(Request $request): StreamedResponse|JsonResponse
    {
        $url = $request->query('url');
        if (! $this->ig->isAllowedCdn($url)) {
            return response()->json(['error' => 'URL não permitido.'], 400);
        }

        $up = Http::withHeaders(['User-Agent' => 'Mozilla/5.0'])->withOptions(['stream' => true])->timeout(60)->get($url);
        if (! $up->ok()) {
            return response()->json(['error' => 'Falha ao baixar.'], 502);
        }

        $type = $up->header('Content-Type') ?: 'application/octet-stream';
        $ext = str_contains($type, 'video') ? 'mp4' : 'jpg';
        $name = substr(preg_replace('/[^\w-]/', '', (string) $request->query('name', 'snapinsta')), 0, 40) ?: 'snapinsta';
        $body = $up->toPsrResponse()->getBody();

        return response()->stream(function () use ($body) {
            while (! $body->eof()) {
                echo $body->read(8192);
                flush();
            }
        }, 200, [
            'Content-Type' => $type,
            'Content-Disposition' => "attachment; filename=\"{$name}.{$ext}\"",
        ]);
    }
}
