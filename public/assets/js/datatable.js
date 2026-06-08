let isMobile = window.matchMedia("(max-width: 768px)").matches;





// -------------------------- User Management --------------------------------------
// User_Management_table
$(document).ready(function () {
    let options = {
        responsive: true,
        fixedHeader: true,
        paging: true,
        scrollCollapse: false,
        scrollX: true,
        scrollY: 450,
        lengthMenu: [
            [10, 25, 50, -1],
            [10, 25, 50, "All"],
        ],
        layout: {
            topStart: {
                buttons: [
                    {
                        extend: "pageLength",
                    },
                    {
                        extend: "excel",

                        className: "btn btn-success btn-sm",
                        title: "Gupta Agro ( User Management Details ) ",
                        exportOptions: {
                            columns: [0, 1, 2, 3, 4, 5],
                            format: {
                                body: function (data, row, column, node) {
                                    var text = $("<div>").html(data).text();
                                    return text.replace(/\s+/g, " ").trim();
                                },
                            },
                        },
                    },

                ],
            },
        },
    };
    if (!isMobile) {
        options.scrollX = true;
        options.fixedColumns = {
            end: 1,
        };
    }


    let dt = new DataTable("#User_Management_table", options);

});


// Role_Management_table
// -------------------------- Role Management --------------------------------------
$(document).ready(function () {
    let options = {
        responsive: true,
        // fixedColumns: {
        //     start: 1,
        //     end: 1,
        // },
        fixedHeader: true,
        paging: true,
        scrollCollapse: false,
        scrollX: true,
        scrollY: 450,
        lengthMenu: [
            [10, 25, 50, -1],
            [10, 25, 50, "All"],
        ],
        layout: {
            top1: {
                searchPanes: {
                    viewTotal: true,
                    columns: [0, 1],
                    initCollapsed: true,
                },
            },
            topStart: {
                buttons: [
                    {
                        extend: "pageLength",
                    },
                    {
                        extend: "excel",
                        text: "Excel",
                        title: "Gupta Agro ( Role Management Details )",
                        exportOptions: {
                            columns: [0, 1],
                            format: {
                                body: function (data, row, column, node) {
                                    // Convert HTML → plain text
                                    var text = $("<div>").html(data).text();

                                    // Multiple spaces / line-breaks ko single space bana do
                                    return text.replace(/\s+/g, " ").trim();
                                },
                            },
                        },
                    },
                    // {
                    //     extend: "print",
                    //     text: "Print",
                    //     title: "Gupta Agro ( Role Management Details )",
                    //     exportOptions: {
                    //         columns: [0, 1],
                    //     },
                    // },
                ],
            },
        },
    };
    // Agar mobile nahi hai (desktop/tablet) tab hi fixedColumns add karo
    if (!isMobile) {
        options.scrollX = true;
        options.fixedColumns = {
            end: 1,
        };
    }

    // Initialize DataTables
    let dt = new DataTable("#Role_Management_table", options);
});


// -------------------------- Project Type Management --------------------------------------
$(document).ready(function () {
    let options = {
        responsive: true,

        fixedHeader: true,
        paging: true,
        scrollCollapse: false,
        scrollX: true,
        scrollY: 450,
        lengthMenu: [
            [10, 25, 50, -1],
            [10, 25, 50, "All"],
        ],
        columnDefs: [
            {
                targets: "_all", // Sabhi columns par apply karega
                className: "text-start", // Bootstrap ki left align class
            },
        ],
        layout: {
            topStart: {
                buttons: [
                    {
                        extend: "pageLength",
                    },
                    {
                        extend: "excel",
                        text: "Excel",
                        title: "Project Type Master Details (Gupta Agro)",
                        exportOptions: {
                            columns: [0, 1, 2, 3, 4, 5],
                            format: {
                                body: function (data, row, column, node) {
                                    // Convert HTML → plain text
                                    var text = $("<div>").html(data).text();

                                    // Multiple spaces / line-breaks ko single space bana do
                                    return text.replace(/\s+/g, " ").trim();
                                },
                            },
                        },
                    },
                ],
            },
        },
    };
    // Agar mobile nahi hai (desktop/tablet) tab hi fixedColumns add karo
    if (!isMobile) {
        options.scrollX = true;
        options.fixedColumns = {
            end: 1,
        };
    }

    // Initialize DataTables
    // let dt = new DataTable("#Project_Type_Management_table", options);
});


// -------------------------- Contractor Management --------------------------------------
$(document).ready(function () {
    let options = {
        responsive: true,
        fixedHeader: true,
        paging: true,
        scrollCollapse: false,
        scrollX: true,
        scrollY: 450,
        lengthMenu: [
            [10, 25, 50, -1],
            [10, 25, 50, "All"],
        ],
        // --- Alignment Fix Start ---
        columnDefs: [
            {
                targets: "_all", // Sabhi columns par apply karega
                className: "text-start", // Bootstrap ki left align class
            },
        ],
        // --- Alignment Fix End ---
        layout: {
            topStart: {
                buttons: [
                    {
                        extend: "pageLength",
                    },
                    {
                        extend: "excel",
                        text: '<i class="bi bi-file-earmark-excel"></i> Excel',
                        className: "btn btn-success btn-sm",
                        title: "Contractor Master Details (Gupta Agro)",
                        exportOptions: {
                            columns: [0, 1, 2, 3, 4, 5, 6],
                            format: {
                                body: function (data, row, column, node) {
                                    var text = $("<div>").html(data).text();
                                    return text.replace(/\s+/g, " ").trim();
                                },
                            },
                        },
                    },
                ],
            },
        },
    };

    if (!window.isMobile) {
        options.scrollX = true;
        options.fixedColumns = {
            end: 1,
        };
    }

    // if ($("#Contractor_Management_table").length > 0) {
    //     let dt = new DataTable("#Contractor_Management_table", options);
    // }
});


// -------------------------- Supplier Management --------------------------------------
$(document).ready(function () {
    let options = {
        responsive: true,
        fixedHeader: true,
        paging: true,
        scrollCollapse: false,
        scrollX: true,
        scrollY: 450,
        lengthMenu: [
            [10, 25, 50, -1],
            [10, 25, 50, "All"],
        ],
        // --- Alignment Fix ---
        columnDefs: [
            {
                targets: "_all",
                className: "text-start align-middle", // Left align + Vertical center
            },
            {
                targets: [-1], // Action column ko non-sortable banane ke liye
                orderable: false,
                searchable: false,
            },
        ],
        layout: {
            topStart: {
                buttons: [
                    {
                        extend: "pageLength",
                    },
                    {
                        extend: "excel",
                        text: '<i class="bi bi-file-earmark-excel"></i> Excel',
                        className: "btn btn-success btn-sm",
                        title: "Supplier Master Details (Gupta Agro)", // Export title change kiya
                        exportOptions: {
                            columns: [0, 1, 2, 3, 4, 5, 6, 7], // Sirf data columns (Action exclude)
                            format: {
                                body: function (data, row, column, node) {
                                    // HTML tags ko remove karke clean text nikalne ke liye
                                    var text = $("<div>").html(data).text();
                                    return text.replace(/\s+/g, " ").trim();
                                },
                            },
                        },
                    },
                ],
            },
        },
    };

    // Mobile check for Fixed Columns (Desktop par Action column fixed rahega)
    if (!window.isMobile) {
        options.fixedColumns = {
            right: 1, // End se first column (Action) ko fix karega
        };
    }

    // ID Change: Supplier_Management_table
    // if ($("#Supplier_Management_table").length > 0) {
    //     new DataTable("#Supplier_Management_table", options);
    // }
});

// -------------------------- Customer Management --------------------------------------
$(document).ready(function () {
    let options = {
        responsive: true,
        fixedHeader: true,
        paging: true,
        scrollCollapse: false,
        scrollX: true,
        scrollY: 450,
        lengthMenu: [
            [10, 25, 50, -1],
            [10, 25, 50, "All"],
        ],
        // --- Alignment Fix ---
        columnDefs: [
            {
                targets: "_all",
                className: "text-start align-middle", // Left align + Vertical center
            },
            {
                targets: [-1], // Action column ko non-sortable banane ke liye
                orderable: false,
                searchable: false,
            },
        ],
        layout: {
            topStart: {
                buttons: [
                    {
                        extend: "pageLength",
                    },
                    {
                        extend: "excel",
                        text: '<i class="bi bi-file-earmark-excel"></i> Excel',
                        className: "btn btn-success btn-sm",
                        title: "Customer Master Details (Gupta Agro)", // Export title change kiya
                        exportOptions: {
                            columns: [0, 1, 2, 3, 4, 5, 6, 7], // Sirf data columns (Action exclude)
                            format: {
                                body: function (data, row, column, node) {
                                    // HTML tags ko remove karke clean text nikalne ke liye
                                    var text = $("<div>").html(data).text();
                                    return text.replace(/\s+/g, " ").trim();
                                },
                            },
                        },
                    },
                ],
            },
        },
    };

    // Mobile check for Fixed Columns (Desktop par Action column fixed rahega)
    if (!window.isMobile) {
        options.fixedColumns = {
            right: 1, // End se first column (Action) ko fix karega
        };
    }

    // ID Change: Customer_Management_table
    // if ($("#Customer_Management_table").length > 0) {
    //     new DataTable("#Customer_Management_table", options);
    // }
});





    
// -------------------------- Item Master Management --------------------------------------
// -------------------------- Task Master Management --------------------------------------
$(document).ready(function () {
    let options = {
        responsive: true,
        fixedHeader: true,
        paging: true,
        scrollCollapse: false,
        scrollX: true,
        scrollY: 450,
        lengthMenu: [
            [10, 25, 50, -1],
            [10, 25, 50, "All"],
        ],
        columnDefs: [
            {
                targets: "_all",
                className: "text-center",
            },
        ],
        layout: {
            topStart: {
                buttons: [
                    {
                        extend: "pageLength",
                    },
                    {
                        extend: "excel",
                        text: "Excel",
                        title: "Task Master Details",
                        exportOptions: {
                            columns: [0, 1, 2, 3, 4, 5],
                            format: {
                                body: function (data, row, column, node) {
                                    var text = $("<div>").html(data).text();
                                    return text.replace(/\s+/g, " ").trim();
                                },
                            },
                        },
                    },
                ],
            },
        },
    };
    if (!isMobile) {
        options.scrollX = true;
        options.fixedColumns = {
            end: 1,
        };
    }

    if ($("#Task_Master_table").length > 0) {
        new DataTable("#Task_Master_table", options);
    }
});

// -------------------------- Quotation Management --------------------------------------
$(document).ready(function () {
    let options = {
        responsive: true,
        fixedHeader: true,
        paging: true,
        scrollCollapse: false,
        scrollX: true,
        scrollY: 450,
        lengthMenu: [
            [10, 25, 50, -1],
            [10, 25, 50, "All"],
        ],
        columnDefs: [
            {
                targets: "_all",
                className: "text-center align-middle",
            },
        ],
        layout: {
            topStart: {
                buttons: [
                    {
                        extend: "pageLength",
                    },
                    {
                        extend: "excel",
                        text: '<i class="bi bi-file-earmark-excel"></i> Excel',
                        className: "btn btn-success btn-sm",
                        title: "Gupta Agro ( Quotation Details )",
                        exportOptions: {
                            columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10],
                            format: {
                                body: function (data, row, column, node) {
                                    var text = $("<div>").html(data).text();
                                    return text.replace(/\s+/g, " ").trim();
                                },
                            },
                        },
                    },
                ],
            },
        },
    };

    if (!window.isMobile) {
        options.fixedColumns = {
            right: 1,
        };
    }

    if ($("#Quotation_table").length > 0) {
        new DataTable("#Quotation_table", options);
    }
});


$(document).ready(function () {
    // ---------------------- State Master Management --------------------------------------

    // -------------------------- Scheme Master Management --------------------------------------
    if ($("#Scheme_Master_table").length > 0) {
        new DataTable("#Scheme_Master_table", {
            responsive: true,
            fixedHeader: true,
            paging: true,
            scrollX: true,
            scrollY: 450,
            columnDefs: [
                { targets: "_all", className: "text-start align-middle" },
                { targets: [-1], orderable: false, searchable: false }
            ],
            layout: {
                topStart: {
                    buttons: [
                        { extend: "pageLength" },
                        {
                            extend: "excel",
                            text: '<i class="bi bi-file-earmark-excel"></i> Excel',
                            className: "btn btn-success btn-sm",
                            title: "Scheme Master Details",
                            exportOptions: { columns: ":not(:last-child)" }
                        }
                    ]
                }
            },
            fixedColumns: window.isMobile ? false : { right: 1 }
        });
    }
});



$(document).ready(function () {
    let options = {
        responsive: true,
        fixedHeader: true,
        paging: true,
        scrollCollapse: false,
        scrollX: true,
        scrollY: 450,
        lengthMenu: [
            [10, 25, 50, -1],
            [10, 25, 50, "All"],
        ],
        columnDefs: [
            {
                targets: "_all",
                className: "text-center align-middle",
            },
        ],
        layout: {
            topStart: {
                buttons: [
                    {
                        extend: "pageLength",
                    },
                    {
                        extend: "excel",
                        text: '<i class="bi bi-file-earmark-excel"></i> Excel',
                        className: "btn btn-success btn-sm",
                        title: "Gupta Agro ( Departments Index )",
                        exportOptions: {
                            columns: [0, 1, 2, 3, 4],
                            format: {
                                body: function (data, row, column, node) {
                                    var text = $("<div>").html(data).text();
                                    return text.replace(/\s+/g, " ").trim();
                                },
                            },
                        },
                    },
                ],
            },
        },
    };

    if (!window.isMobile) {
        options.fixedColumns = {
            right: 1,
        };
    }

    if ($("#Department_table").length > 0) {
        new DataTable("#Department_table", options);
    }
});

// retail project
$(document).ready(function () {
    let options = {
        responsive: true,
        fixedHeader: true,
        paging: true,
        scrollCollapse: false,
        scrollX: true,
        scrollY: 450,
        lengthMenu: [
            [10, 25, 50, -1],
            [10, 25, 50, "All"],
        ],
        columnDefs: [
            {
                targets: "_all",
                className: "text-center",
            },
        ],
        layout: {
            topStart: {
                buttons: [
                    {
                        extend: "pageLength",
                    },
                    {
                        extend: "excel",
                        text: "Excel",
                        title: "Retail Project Templates",
                        exportOptions: {
                            columns: [0, 1, 2, 3, 4, 5],
                            format: {
                                body: function (data, row, column, node) {
                                    var text = $("<div>").html(data).text();
                                    return text.replace(/\s+/g, " ").trim();
                                },
                            },
                        },
                    },
                ],
            },
        },
    };
    if (!isMobile) {
        options.scrollX = true;
        options.fixedColumns = {
            end: 1,
        };
    }

    if ($("#Retail_Project_table").length > 0) {
        new DataTable("#Retail_Project_table", options);
    }
});
