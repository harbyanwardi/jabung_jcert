@extends('layouts.app')

@section('title', __('menu.features') . ' - J-Cert Indonesia')

@section('content')
<div class="features-container py-5">
    <!-- Header Section -->
    <div class="container">
        <div class="page-header mb-5">
            <h1 class="page-title mb-3">{{ __('menu.features') }}</h1>
        </div>

        <!-- A. Pengenalan (Introduction) -->
        <div class="features-section mb-5" id="pengenalan">
            <h2 class="section-title mb-4">
                <span class="section-badge">A</span>
                {{ __('features.introduction_title') }}
            </h2>
            <div class="introduction-content p-4 bg-light rounded">
                <p class="lead">
                    {{ __('features.introduction_description_1') }}
                </p>
                <p>
                    {{ __('features.introduction_description_2') }}
                </p>
            </div>
        </div>

        <!-- B. Level-level Ujian J-Cert -->
        <div class="features-section mb-5" id="level">
            <h2 class="section-title mb-4">
                <span class="section-badge">B</span>
                {{ __('features.levels_title') }}
            </h2>
            <div class="table-responsive">
                <table class="table table-striped table-hover exam-levels-table">
                    <thead class="table-dark">
                        <tr>
                            <th>{{ __('features.level_label') }}</th>
                            <th>{{ __('features.jlpt_equivalent') }}</th>
                            <th>{{ __('features.qualification_standard') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($examLevels as $level)
                        <tr>
                            <td>
                                <strong class="level-badge level-{{ strtolower(str_replace('.', '-', $level->level_code)) }}">
                                    {{ $level->level_code }}
                                </strong>
                            </td>
                            <td>
                                @if ($level->jlpt_equivalent)
                                    <span class="badge bg-info">{{ $level->jlpt_equivalent }}</span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td>
                                <p class="mb-0">{{ $level->qualification_standard }}</p>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- C. Bentuk Soal Ujian -->
        <div class="features-section mb-5" id="bentuk">
            <h2 class="section-title mb-4">
                <span class="section-badge">C</span>
                {{ __('features.question_forms_title') }}
            </h2>
            <p class="lead mb-4">
                {{ __('features.question_forms_intro') }}
            </p>
            <div class="row">
                @foreach ($examQuestionForms as $form)
                <div class="col-md-4 mb-4">
                    <div class="card exam-form-card h-100 shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">
                                <span class="japanese-text">{{ $form->japanese_name }}</span>
                            </h5>
                            <h6 class="card-subtitle mb-3 text-primary">{{ $form->type_name }}</h6>
                            <p class="card-text small">{{ $form->description }}</p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- D. Jenis Soal dan Waktu Ujian -->
        <div class="features-section mb-5" id="waktu">
            <h2 class="section-title mb-4">
                <span class="section-badge">D</span>
                {{ __('features.exam_time_title') }}
            </h2>
            <p class="lead mb-4">
                {{ __('features.exam_time_intro') }}
            </p>

            <div class="accordion" id="accordionExams">
                @foreach ($examSections as $level)
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button @if ($loop->first) @else collapsed @endif" 
                                type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{ $loop->index }}">
                            <strong class="level-badge level-{{ strtolower(str_replace('.', '-', $level->level_code)) }}">
                                {{ $level->level_code }}
                            </strong>
                            <span class="ms-3">{{ $level->qualification_standard }}</span>
                        </button>
                    </h2>
                    <div id="collapse{{ $loop->index }}" class="accordion-collapse collapse @if ($loop->first) show @endif" 
                         data-bs-parent="#accordionExams">
                        <div class="accordion-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0 exam-time-table">
                                    <thead class="table-light">
                                        <tr>
                                            <th>{{ __('features.question_type') }}</th>
                                            <th class="text-end">{{ __('features.time_minutes') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($level->sections as $section)
                                        <tr>
                                            <td>{{ $section->section_name }}</td>
                                            <td class="text-end">
                                                <span class="badge bg-success">{{ $section->duration_minutes }}</span>
                                            </td>
                                        </tr>
                                        @endforeach
                                        @if ($level->sections->count() > 0)
                                        <tr class="table-info fw-bold">
                                            <td>{{ __('features.total_time') }}</td>
                                            <td class="text-end">
                                                <span class="badge bg-primary" style="font-size: 0.9rem;">
                                                    {{ $level->sections->sum('duration_minutes') }} {{ __('features.minutes') }}
                                                </span>
                                            </td>
                                        </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Additional Info -->
        <div class="alert alert-info mt-5" role="alert">
            <strong>{{ __('features.additional_info') }}</strong>
            <p class="mb-0 mt-2">
                {{ __('features.test_fee') }}
            </p>
        </div>
    </div>
</div>

<style>
.features-container {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
}

.section-badge {
    display: inline-block;
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, #5bbdd6, #7ecfe0);
    color: white;
    text-align: center;
    line-height: 40px;
    border-radius: 50%;
    font-weight: bold;
    margin-right: 15px;
    font-size: 1.2rem;
}

.section-title {
    font-size: 1.8rem;
    color: #333;
    font-weight: 600;
    display: flex;
    align-items: center;
    padding-bottom: 15px;
    border-bottom: 3px solid #5bbdd6;
}

.level-badge {
    display: inline-block;
    padding: 5px 12px;
    border-radius: 20px;
    font-weight: bold;
    color: white;
    font-size: 0.95rem;
}

.level-c2 { background-color: #d32f2f; }
.level-c1 { background-color: #f57c00; }
.level-b2 { background-color: #fbc02d; color: #333; }
.level-b1 { background-color: #388e3c; }
.level-a2-2 { background-color: #1976d2; }
.level-a2-1 { background-color: #5bbdd6; }

.exam-levels-table {
    font-size: 0.95rem;
}

.exam-levels-table td {
    vertical-align: middle;
    padding: 15px;
}

.exam-form-card {
    border: 2px solid #e0e0e0;
    border-left: 5px solid #5bbdd6;
    transition: all 0.3s ease;
}

.exam-form-card:hover {
    border-color: #5bbdd6;
    box-shadow: 0 8px 16px rgba(91, 189, 214, 0.15) !important;
    transform: translateY(-2px);
}

.japanese-text {
    font-size: 1.1rem;
    font-weight: 600;
    color: #5bbdd6;
}

.exam-time-table {
    font-size: 0.95rem;
}

.exam-time-table td {
    padding: 12px 15px;
}

.accordion-button:not(.collapsed) {
    background-color: #e3f2fd;
    color: #0d47a1;
}

.accordion-button:focus {
    box-shadow: none;
    border-color: #5bbdd6;
}

.introduction-content {
    border-left: 5px solid #5bbdd6;
    font-size: 1rem;
    line-height: 1.7;
}

.introduction-content p {
    margin-bottom: 1rem;
}

.page-header {
    text-align: center;
    padding: 20px 0;
}

.page-title {
    font-size: 2.5rem;
    color: #333;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
}

@media (max-width: 768px) {
    .section-title {
        font-size: 1.3rem;
    }

    .page-title {
        font-size: 1.8rem;
    }

    .section-badge {
        width: 35px;
        height: 35px;
        line-height: 35px;
        font-size: 1rem;
        margin-right: 10px;
    }

    .exam-form-card {
        margin-bottom: 15px;
    }
}
</style>
@endsection
