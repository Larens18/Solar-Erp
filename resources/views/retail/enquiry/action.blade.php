                                                    <div class="dropdown">
                                                        <button class="shadow-none btn btn-light btn-sm" type="button"
                                                            data-bs-toggle="dropdown">
                                                            <i class="bi bi-three-dots-vertical"></i>
                                                        </button>
                                                        <ul class="border-0 shadow dropdown-menu dropdown-menu-end">
                                                            <li>
                                                                <a class="dropdown-item"
                                                                    href="{{ route('enquiry.show', $row->id) }}">
                                                                    <i class="bi bi-eye text-info me-2"></i> View
                                                                </a>
                                                            </li>
                                                            @if ($row->status == 'New')
                                                                <li>
                                                                    <a class="dropdown-item"
                                                                        href="{{ route('enquiry.edit', $row->id) }}">
                                                                        <i
                                                                            class="bi bi-pencil-square text-primary me-2"></i>
                                                                        Edit
                                                                    </a>
                                                                </li>
                                                                {{-- @if ($enquiry->status != 'Quoted')
                                                                    <li>
                                                                        <form
                                                                            action="{{ route('enquiry.update', $enquiry->id) }}"
                                                                            method="POST" class="d-inline">
                                                                            @csrf @method('PUT')
                                                                            <input type="hidden" name="status"
                                                                                value="Quoted">
                                                                            <button type="submit"
                                                                                class="dropdown-item text-warning"
                                                                                onclick="return confirm('Mark as Quoted?')">
                                                                                <i
                                                                                    class="bi bi-file-earmark-check me-2"></i>
                                                                                Quote
                                                                            </button>
                                                                        </form>
                                                                    </li>
                                                                @endif
                                                                <li>
                                                                    <a href="{{ route('follow_up.enquiry', $enquiry->id) }}"
                                                                        class="dropdown-item text-info">
                                                                        <i class="bi bi-telephone-forward me-2"></i>
                                                                        Follow Up
                                                                    </a>
                                                                </li>
                                                                @if ($enquiry->status != 'Won')
                                                                    <li>
                                                                        <form
                                                                            action="{{ route('enquiry.update', $enquiry->id) }}"
                                                                            method="POST" class="d-inline">
                                                                            @csrf @method('PUT')
                                                                            <input type="hidden" name="status"
                                                                                value="Won">
                                                                            <button type="submit"
                                                                                class="dropdown-item text-success"
                                                                                onclick="return confirm('Mark as Won?')">
                                                                                <i class="bi bi-check-circle me-2"></i> Won
                                                                            </button>
                                                                        </form>
                                                                    </li>
                                                                @endif --}}
                                                                {{-- <li>
                                                                    <hr class="dropdown-divider">
                                                                </li> --}}
                                                                <li>
                                                                    <form
                                                                        action="{{ route('enquiry.destroy', $row->id) }}"
                                                                        method="POST" class="d-inline">
                                                                        @csrf @method('DELETE')
                                                                        <button type="submit"
                                                                            class="dropdown-item text-danger delete-confirm">
                                                                            <i class="bi bi-trash me-2"></i> Close
                                                                        </button>
                                                                    </form>
                                                                </li>
                                                            @else
                                                                {{-- <li>
                                                                    <form
                                                                        action="{{ route('enquiry.restore', $enquiry->id) }}"
                                                                        method="POST" class="d-inline">
                                                                        @csrf
                                                                        <button type="submit"
                                                                            class="dropdown-item text-success">
                                                                            <i
                                                                                class="bi bi-arrow-counterclockwise me-2"></i>
                                                                            Restore
                                                                        </button>
                                                                    </form>
                                                                </li> --}}
                                                            @endif
                                                            @if ($row->status == 'New')
                                                                <li>
                                                                    {{-- @dump($enquiry->id); --}}
                                                                    <a class="dropdown-item text-success"
                                                                        href="{{ route('quotation.create', $row->id) }}">
                                                                        <i class="bi bi-file-earmark-plus me-2"></i>
                                                                        Create
                                                                        Quotation
                                                                    </a>
                                                                </li>
                                                            @endif
                                                            <li>
                                                                <a href="{{ route('enquiry.follow_up', $row->id) }}"
                                                                    class="dropdown-item text-info">
                                                                    <i class="bi bi-telephone-forward me-2"></i>
                                                                    Follow Up
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </div>
