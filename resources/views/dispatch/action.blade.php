  <div class="dropdown">
      <a class="btn btn-light btn-sm shadow-none" href="#" data-bs-toggle="dropdown">
          <i class="bi bi-three-dots-vertical"></i>
      </a>
      <ul class="dropdown-menu dropdown-menu-end shadow border-0">
          @can('Dispatch-View')
              <li>
                  <a class="dropdown-item" href="{{ route('dispatch.show', $row->id) }}">
                      <i class="bi bi-eye text-info me-2"></i> View
                  </a>
              </li>
              <li>
                  <a class="dropdown-item d-flex align-items-center" target="_blank"
                      href="{{ route('dispatch.pdf', $row->id) }}">
                      <i class="bi bi-file-earmark-pdf me-2 text-danger"></i> PDF
                  </a>
              </li>
          @endcan
          @can('Quotation-Pdf')
              <li>
                  <a class="dropdown-item d-flex align-items-center whatsappQuotationBtn" href="#"
                      data-id="{{ $id }}">

                      <i class="bi bi-whatsapp me-2 text-success"></i>
                      Send WhatsApp
                  </a>
              </li>
          @endcan
          @can('Dispatch-Edit')
              <li>
                  <a class="dropdown-item" href="{{ route('dispatch.edit', $row->id) }}">
                      <i class="bi bi-pencil-square text-primary me-2"></i> Edit
                  </a>
              </li>
          @endcan
      </ul>
  </div>
