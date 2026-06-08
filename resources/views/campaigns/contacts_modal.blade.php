<div class="table-responsive">

    <table class="table table-bordered align-middle">

        <thead class="table-light">

            <tr>

                <th>S.No</th>

                <th>Name</th>

                <th>Phone</th>

                <th>Email</th>

                <th>Status</th>

                <th>Sent At</th>

            </tr>

        </thead>

        <tbody>

            @forelse($campaign->items as $key => $item)
                <tr>

                    <td>{{ $key + 1 }}</td>

                    <td>

                        {{ $item->contact_name }}

                    </td>

                    <td>

                        {{ $item->contact_number }}

                    </td>

                    <td>

                        {{ $item->contact_email }}

                    </td>

                    <td>

                        @if ($item->status == 'delivered')
                            <span class="badge bg-success">

                                Delivered

                            </span>
                        @elseif($item->status == 'failed')
                            <span class="badge bg-danger">

                                Failed

                            </span>
                        @else
                            <span class="badge bg-primary">

                                Pending

                            </span>
                        @endif

                    </td>

                    <td>

                        {{ $item->sent_at ?? '-' }}

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="6" class="text-center">

                        No Contacts Found

                    </td>

                </tr>
            @endforelse

        </tbody>

    </table>

</div>
