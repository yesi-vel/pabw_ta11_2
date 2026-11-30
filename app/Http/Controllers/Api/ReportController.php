<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreReportRequest;
use App\Http\Requests\UpdateReportRequest;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ReportController extends Controller
{
    public function index()
    {
        $reports = Report::with('user:id,name,email,role')
            ->latest()
            ->get();

        return response()->json([
            'data' => $reports,
        ], 200);
    }

    public function store(StoreReportRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = $request->user()->id;
        $data['status_penanganan'] = $data['status_penanganan'] ?? 'Perlu Penanganan';

        if ($request->hasFile('bukti')) {
            $file = $request->file('bukti');
            $data['bukti_path'] = $file->store('bukti-laporan', 'local');
            $data['bukti_name'] = $file->getClientOriginalName();
        }

        $report = Report::create($data)->load('user:id,name,email,role');

        return response()->json([
            'message' => 'Laporan pencemaran berhasil dibuat.',
            'data' => $report,
        ], 201);
    }

    public function show($id)
    {
        $report = Report::with('user:id,name,email,role')->findOrFail($id);

        return response()->json([
            'data' => $report,
        ], 200);
    }

    public function update(UpdateReportRequest $request, $id)
    {
        $report = Report::findOrFail($id);

        if ($report->user_id !== $request->user()->id && $request->user()->role !== 'admin') {
            return response()->json([
                'message' => 'Anda tidak memiliki izin untuk mengubah laporan ini.',
            ], 403);
        }

        $data = $request->validated();

        if ($request->hasFile('bukti')) {
            if ($report->bukti_path && Storage::disk('local')->exists($report->bukti_path)) {
                Storage::disk('local')->delete($report->bukti_path);
            }

            $file = $request->file('bukti');
            $data['bukti_path'] = $file->store('bukti-laporan', 'local');
            $data['bukti_name'] = $file->getClientOriginalName();
        }

        $report->update($data);
        $report->load('user:id,name,email,role');

        return response()->json([
            'message' => 'Laporan berhasil diperbarui.',
            'data' => $report,
        ], 200);
    }

    public function destroy(Request $request, $id)
    {
        $report = Report::findOrFail($id);

        if ($report->user_id !== $request->user()->id && $request->user()->role !== 'admin') {
            return response()->json([
                'message' => 'Anda tidak memiliki izin untuk menghapus laporan ini.',
            ], 403);
        }

        if ($report->bukti_path && Storage::disk('local')->exists($report->bukti_path)) {
            Storage::disk('local')->delete($report->bukti_path);
        }

        $report->delete();

        return response()->json([
            'message' => 'Laporan berhasil dihapus.',
        ], 200);
    }

    public function bukti($id)
    {
        $report = Report::findOrFail($id);

        if (! $report->bukti_path || ! Storage::disk('local')->exists($report->bukti_path)) {
            return response()->json([
                'message' => 'Foto bukti tidak ditemukan.',
            ], 404);
        }

        $fullPath = Storage::disk('local')->path($report->bukti_path);

        return response()->file($fullPath);
    }
}