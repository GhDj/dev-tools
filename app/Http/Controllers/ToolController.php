<?php

namespace App\Http\Controllers;

use App\Support\ToolCatalog;
use Illuminate\View\View;

class ToolController extends Controller
{
    public function index(): View
    {
        $tools = ToolCatalog::all();

        return view('home', compact('tools'));
    }

    public function csv(): View
    {
        return view('tools.csv');
    }

    public function yaml(): View
    {
        return view('tools.yaml');
    }

    public function json(): View
    {
        return view('tools.json');
    }

    public function markdown(): View
    {
        return view('tools.markdown');
    }

    public function sql(): View
    {
        return view('tools.sql');
    }

    public function base64(): View
    {
        return view('tools.base64');
    }

    public function uuid(): View
    {
        return view('tools.uuid');
    }

    public function hash(): View
    {
        return view('tools.hash');
    }

    public function url(): View
    {
        return view('tools.url');
    }

    public function codeEditor(): View
    {
        return view('tools.code-editor');
    }

    public function regex(): View
    {
        return view('tools.regex');
    }

    public function baseConverter(): View
    {
        return view('tools.base-converter');
    }

    public function slugGenerator(): View
    {
        return view('tools.slug-generator');
    }

    public function colorPicker(): View
    {
        return view('tools.color-picker');
    }

    public function qrCode(): View
    {
        return view('tools.qr-code');
    }

    public function htmlEntity(): View
    {
        return view('tools.html-entity');
    }

    public function textCase(): View
    {
        return view('tools.text-case');
    }

    public function password(): View
    {
        return view('tools.password-generator');
    }

    public function lorem(): View
    {
        return view('tools.lorem-ipsum');
    }

    public function cron(): View
    {
        return view('tools.cron-parser');
    }

    public function jwt(): View
    {
        return view('tools.jwt');
    }

    public function timestamp(): View
    {
        return view('tools.timestamp');
    }

    public function diff(): View
    {
        return view('tools.diff');
    }

    public function sortLines(): View
    {
        return view('tools.sort-lines');
    }

    public function jsonToTypescript(): View
    {
        return view('tools.json-to-typescript');
    }

    public function chmod(): View
    {
        return view('tools.chmod');
    }

    public function subnet(): View
    {
        return view('tools.subnet');
    }

    public function httpStatus(): View
    {
        return view('tools.http-status', [
            'codes' => require resource_path('content/http-status.php'),
        ]);
    }
}
