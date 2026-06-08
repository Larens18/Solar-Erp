<div class="card-body">

    <div class="row">

        <div class="col-md-6 mb-3">
            <label class="form-label">Group Name <span class="text-danger">*</span></label>

            <input type="text" value="{{ old('group_name', isset($campaignGroupContacts) ? $campaignGroupContacts->group_name : '') }}" name="group_name" class="form-control" placeholder="Enter Group Name" required>
        </div>

        <div class="col-md-6 mb-3">
            <label class="form-label">Remark</label>

            <textarea type="text" name="remark" class="form-control" placeholder="Optional Remark">{{ old('remark', isset($campaignGroupContacts) ? $campaignGroupContacts->remark : '') }}</textarea>
        </div>

    </div>

</div>
