<!-- Index page for listing tests in a challenge -->
@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Tests for Challenge</h1>

        <table class="table">
            <thead>
            <tr>
                <th>Input File</th>
                <th>Answer File</th>
            </tr>
            </thead>
            <tbody>
            @foreach($inputFiles as $index => $inputFile)
                <tr>
                    <td>
                        <a href="{{ $inputFile }}" target="_blank">{{ basename($inputFile) }}</a>
                    </td>
                    <td>
                        @php
                            $outputFile = str_replace('.in', '.ans', $inputFile);
                        @endphp
                        @if(in_array($outputFile, $outputFiles))
                            <a href="{{ $outputFile }}" target="_blank">{{ basename($outputFile) }}</a>
                        @else
                            <span class="text-danger">Missing</span>
                        @endif
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endsection
