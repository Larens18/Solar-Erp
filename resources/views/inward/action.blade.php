  <div class="dropdown">
      <a class="btn btn-light btn-sm shadow-none" href="#" data-bs-toggle="dropdown">
          <i class="bi bi-three-dots-vertical"></i>
      </a>
      <ul class="dropdown-menu dropdown-menu-end shadow border-0">
          @can('Inward-View')
              <li>
                  <a class="dropdown-item" href="{{ route('inward.show', $row->id) }}">
                      <i class="bi bi-eye text-info me-2"></i> View
                  </a>
              </li>
          @endcan
          @can('Inward-Edit')
              <li>
                  <a class="dropdown-item" href="{{ route('inward.edit', $row->id) }}">
                      <i class="bi bi-pencil-square text-primary me-2"></i> Edit
                  </a>
              </li>
          @endcan
      </ul>
  </div>
