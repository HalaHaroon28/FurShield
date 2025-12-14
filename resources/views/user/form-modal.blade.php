<div class="modal fade" id="addHealthRecordModal" tabindex="-1" aria-labelledby="addHealthRecordModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addHealthRecordModalLabel">Add New Health Record for {{ $pet->name }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
           <form id="health-record-form" action="{{ route('health_records.store', ['pet' => $pet->id]) }}" method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="vaccination_date" class="form-label">Vaccination Date</label>
                            <input type="date" class="form-control" id="vaccination_date" name="vaccination_date">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="vaccination_name" class="form-label">Vaccination Name</label>
                            <input type="text" class="form-control" id="vaccination_name" name="vaccination_name" placeholder="e.g., Rabies, Feline Distemper">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="allergies" class="form-label">Allergies</label>
                        <textarea class="form-control" id="allergies" name="allergies" rows="2"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="illnesses" class="form-label">Illness</label>
                        <textarea class="form-control" id="illnesses" name="illnesses" rows="2"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="treatment_history" class="form-label">Treatment History</label>
                        <textarea class="form-control" id="treatment_history" name="treatment_history" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="milestones" class="form-label">Milestones</label>
                        <textarea class="form-control" id="milestones" name="milestones" rows="2"></textarea>
                    </div>
                    <hr>
                    <div class="mb-3">
                        <label for="files" class="form-label">Upload Certificates / Reports (Max 8 Images/Files)</label>
                        <input class="form-control" type="file" id="files" name="files[]" multiple accept="image/*,.pdf">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Insurance Policy</label>
                        <div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" id="insurance_yes" name="insurance_policy" value="1">
                                <label class="form-check-label" for="insurance_yes">Yes</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" id="insurance_no" name="insurance_policy" value="0" checked>
                                <label class="form-check-label" for="insurance_no">No</label>
                            </div>
                        </div>
                    </div>
                    <div id="error-message" class="alert alert-danger d-none"></div>
                    <div id="success-message" class="alert alert-success d-none"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save Record</button>
                </div>
            </form>
        </div>
    </div>
</div>