<div class="table-responsive">
    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th>Vaccination</th>
                <th>Date</th>
                <th>Allergies</th>
                <th>Illnesses</th>
                <th>Treatment History</th>
                <th>Milestones</th>
                <th>Insurance Policy</th>
                <th>Attachments</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($records as $record)
                <tr>
                    <td>{{ $record->vaccination_name ?? 'N/A' }}</td>
                    <td>{{ $record->vaccination_date ? $record->vaccination_date->format('M d, Y') : 'N/A' }}</td>
                    <td>{{ $record->allergies ?? 'N/A' }}</td>
                    <td>{{ $record->illnesses ?? 'N/A' }}</td>
                    <td>{{ $record->treatment_history ?? 'N/A' }}</td>
                    <td>{{ $record->milestones ?? 'N/A' }}</td>
                    <td>
                        @if ($record->insurance_policy)
                            <span class="badge bg-success">Yes</span>
                        @else
                            <span class="badge bg-danger">No</span>
                        @endif
                    </td>
                    <td>
                        @if ($record->images->isNotEmpty())
                            @foreach ($record->images as $image)
                                <a href="{{ asset('storage/' . $image->image_path) }}" target="_blank" class="badge bg-secondary me-1">
                                    View
                                </a>
                            @endforeach
                        @else
                            N/A
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('health_records.edit', [$pet->id, $record->id]) }}" class="btn btn-sm btn-warning">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <form action="{{ route('health_records.destroy', [$pet->id, $record->id]) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this record?')">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
