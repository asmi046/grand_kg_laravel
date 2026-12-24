<?php

namespace App\Http\Controllers;

use App\Models\Company;

class CompanyController extends Controller
{
    public function show(Company $company)
    {
        abort_unless($company->is_published, 404);

        return response()->json([
            'title' => $company->title,
            'img' => $company->img_url,
            'region' => $company->translated('region'),
            'years' => $company->years_label,
            'url' => $company->url,
            'is_own_project' => $company->is_own_project,
            'sections' => $company->sections
                ->map(fn ($section) => [
                    'title' => $section->translated('title'),
                    'url' => $section->url,
                ])
                ->values()
                ->all(),
            'subsections' => $company->subsections
                ->map(fn ($subsection) => [
                    'title' => $subsection->translated('title'),
                    'url' => $subsection->url,
                ])
                ->values()
                ->all(),
        ]);
    }
}
