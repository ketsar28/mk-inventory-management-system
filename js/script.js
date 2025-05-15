// Initialization
$(document).ready(function () {
  // Initialize DataTables with export buttons
  var inventoryTable = $("#inventoryTable").DataTable({
    responsive: true,
    ordering: true,
    lengthMenu: [10, 25, 50, 100],
    pageLength: 10,
    dom: '<"datatable-header"fl>t<"datatable-footer"ip>B',
    autoWidth: false,
    scrollCollapse: true,
    columnDefs: [
      { className: "text-center", targets: [0, 3, 4, 6, 7] },
      { className: "text-wrap", targets: [1, 2] },
      { responsivePriority: 1, targets: 2 }, // Name is high priority
      { responsivePriority: 2, targets: 7 }, // Actions are high priority
      { responsivePriority: 3, targets: 6 }, // Status is medium priority
      { responsivePriority: 10000, targets: [1, 5] }, // Low priority columns
      { orderable: false, targets: 7 },
    ],
    language: {
      search: "Cari:",
      lengthMenu: "Tampilkan _MENU_ data",
      info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
      infoEmpty: "Tidak ada data yang ditampilkan",
      infoFiltered: "(difilter dari _MAX_ total data)",
      paginate: {
        first: "Pertama",
        last: "Terakhir",
        next: "<i class='fas fa-chevron-right'></i>",
        previous: "<i class='fas fa-chevron-left'></i>",
      },
      emptyTable: "Tidak ada data yang tersedia",
      buttons: {
        excel: "Ekspor ke Excel",
        pdf: "Ekspor ke PDF",
        print: "Cetak",
      },
    },
    scrollX: true,
    // Initialize tooltips for action buttons
    drawCallback: function () {
      // Initialize any components that need to be refreshed on table redraw
      $("[title]").tooltip({
        placement: "top",
        trigger: "hover",
        container: "body",
      });
    },
    // Apply table once it's fully initialized to fix alignment
    initComplete: function () {
      // Force redraw to fix header/body alignment
      $(window).trigger("resize");
      this.api().columns.adjust().draw();

      // Add search delay to improve performance
      var searchDelay = null;
      var searchInput = $(".dataTables_filter input");

      searchInput.unbind();
      searchInput.bind("input", function (e) {
        var self = this;
        clearTimeout(searchDelay);
        searchDelay = setTimeout(function () {
          inventoryTable.search(self.value).draw();
        }, 300);
      });
    },
    buttons: [
      {
        extend: "excel",
        text: '<i class="fas fa-file-excel mr-2"></i>Ekspor ke Excel',
        className: "btn-excel d-none", // Hidden button, triggered by our custom button
        title: "MK_Inventaris_Data_" + new Date().toISOString().slice(0, 10),
        messageTop:
          "MK Inventaris - Data per " + new Date().toLocaleDateString("id-ID"),
        exportOptions: {
          columns: ":not(:last-child)",
        },
        customize: function (xlsx) {
          // Add a header with branding
          var sheet = xlsx.xl.worksheets["sheet1.xml"];
          var company = "MK Inventaris";
          var today = new Date().toLocaleDateString("id-ID");

          // Create a bold style for the header
          if (!xlsx.xl["styles.xml"]) {
            xlsx.xl["styles.xml"] = {
              style: [],
            };
          }

          // Add a watermark and additional branding
          $("row:first c", sheet).attr("s", "32");

          // Add company name and date at top
          $("row:first", sheet).after(
            '<row><c t="inlineStr" s="2"><is><t>' +
              company +
              " - Data Resmi</t></is></c></row>"
          );
          $("row:eq(1)", sheet).after(
            '<row><c t="inlineStr" s="2"><is><t>Diunduh pada: ' +
              today +
              "</t></is></c></row>"
          );
          $("row:eq(2)", sheet).after(
            '<row><c t="inlineStr" s="2"><is><t>© ' +
              new Date().getFullYear() +
              " MK Inventaris - Dokumen resmi, dilarang manipulasi</t></is></c></row>"
          );
          $("row:eq(3)", sheet).after("<row></row>");
        },
      },
      {
        extend: "pdf",
        text: '<i class="fas fa-file-pdf mr-2"></i>Ekspor ke PDF',
        className: "btn-pdf d-none", // Hidden button, triggered by our custom button
        title: "MK Inventaris - Data Barang",
        filename: "MK_Inventaris_Data_" + new Date().toISOString().slice(0, 10),
        exportOptions: {
          columns: ":not(:last-child)",
        },
        customize: function (doc) {
          // Set font size and styling
          doc.defaultStyle.fontSize = 10;
          doc.styles.tableHeader.fontSize = 12;
          doc.styles.tableHeader.fillColor = "#800020";
          doc.styles.tableHeader.color = "#ffffff";
          doc.pageMargins = [40, 80, 40, 80];

          // Remove the default title
          doc.content.splice(0, 1);

          // Add a custom header with logo and text
          doc.content.unshift({
            margin: [0, 0, 0, 10],
            alignment: "center",
            image: createLogoBase64(), // Function to create a base64 logo
            width: 100,
          });

          // Add title and description
          doc.content.unshift({
            margin: [0, 10, 0, 10],
            alignment: "center",
            text: "MK Inventaris - Laporan Data Barang",
            fontSize: 18,
            bold: true,
            color: "#800020",
          });

          // Add subtitle with date
          doc.content.splice(2, 0, {
            margin: [0, 0, 0, 20],
            alignment: "center",
            text: "Dibuat pada: " + new Date().toLocaleString("id-ID"),
            fontSize: 10,
            italics: true,
          });

          // Add a watermark on each page
          var watermark = "MK INVENTARIS";
          doc.watermark = {
            text: watermark,
            color: "#800020",
            opacity: 0.1,
            angle: -45,
            bold: true,
          };

          // Add footer to each page
          var objLayout = {};
          objLayout["hLineWidth"] = function (i) {
            return 0.5;
          };
          objLayout["vLineWidth"] = function (i) {
            return 0.5;
          };
          objLayout["hLineColor"] = function (i) {
            return "#aaa";
          };
          objLayout["vLineColor"] = function (i) {
            return "#aaa";
          };
          objLayout["paddingLeft"] = function (i) {
            return 4;
          };
          objLayout["paddingRight"] = function (i) {
            return 4;
          };

          // Apply layout to table
          doc.content[3].layout = objLayout;

          // Add footer with page numbers
          var now = new Date();
          var footer = function (currentPage, pageCount) {
            return {
              columns: [
                {
                  text:
                    "© " +
                    now.getFullYear() +
                    " MK Inventaris - Dokumen resmi, dilarang manipulasi",
                  alignment: "left",
                  fontSize: 8,
                  margin: [40, 10, 0, 0],
                },
                {
                  text:
                    "Halaman " + currentPage.toString() + " dari " + pageCount,
                  alignment: "right",
                  fontSize: 8,
                  margin: [0, 10, 40, 0],
                },
              ],
            };
          };

          doc.footer = footer;
        },
      },
      {
        extend: "print",
        text: '<i class="fas fa-print mr-2"></i>Cetak',
        className: "btn-print",
        title: "MK Inventaris - Data Barang",
        messageTop:
          "<div style='text-align:center;'><h3 style='color:#800020;'>MK Inventaris</h3><p>Data Inventaris per " +
          new Date().toLocaleDateString("id-ID") +
          "</p><p style='font-size:9pt;'>Dokumen resmi, dilarang manipulasi</p></div>",
        exportOptions: {
          columns: ":not(:last-child)",
        },
        customize: function (win) {
          $(win.document.body).css("font-size", "10pt");

          // Add styling to the table
          $(win.document.body)
            .find("table")
            .addClass("compact")
            .css("font-size", "inherit")
            .css("border-collapse", "collapse")
            .css("width", "100%");

          $(win.document.body)
            .find("table th")
            .css("background-color", "#800020")
            .css("color", "white")
            .css("padding", "8px")
            .css("border", "1px solid #ddd");

          $(win.document.body)
            .find("table td")
            .css("padding", "8px")
            .css("border", "1px solid #ddd");

          $(win.document.body)
            .find("table tr:nth-child(even)")
            .css("background-color", "#f9f9f9");

          // Add watermark
          var watermarkText = "MK INVENTARIS";
          var watermark = $("<div>")
            .css({
              position: "absolute",
              top: "30%",
              left: "20%",
              fontSize: "100px",
              opacity: "0.05",
              transform: "rotate(-45deg)",
              "z-index": "-1",
              color: "#800020",
              pointerEvents: "none",
            })
            .text(watermarkText);
          $(win.document.body).append(watermark);

          // Add footer
          var footer =
            "<footer style='position:fixed; bottom:0; left:0; width:100%; text-align:center; font-size:9pt; margin-top:20px; padding:10px 0; border-top:1px solid #ddd;'>" +
            "© " +
            new Date().getFullYear() +
            " MK Inventaris - Dokumen resmi, dilarang manipulasi</footer>";
          $(win.document.body).append(footer);
        },
      },
    ],
    // Auto-update row numbers when data changes
    rowCallback: function (row, data, displayNum, displayIndex, dataIndex) {
      // Update the first cell (ID) to display the correct row number
      $("td:first", row).html(displayIndex + 1);
      return row;
    },
  });

  // Make the DataTables export buttons visible and positioned correctly
  $(".dt-buttons-wrapper")
    .css("position", "static")
    .css("opacity", "1")
    .css("pointer-events", "auto");

  // Move DataTables buttons to the card body for better visibility
  $(".dt-buttons").addClass("export-buttons-container").prependTo(".card-body");

  // Ensure dashboard export buttons work properly by forcing a defined connection
  var excelButton = $(".dt-button.buttons-excel").first();
  var pdfButton = $(".dt-button.buttons-pdf").first();
  var printButton = $(".dt-button.buttons-print").first();

  $("#exportExcelBtn").on("click", function (e) {
    e.preventDefault();
    if (excelButton.length) {
      excelButton.trigger("click");
    } else {
      $(".buttons-excel:first").click();
    }
    return false;
  });

  $("#exportPdfBtn").on("click", function (e) {
    e.preventDefault();
    if (pdfButton.length) {
      pdfButton.trigger("click");
    } else {
      $(".buttons-pdf:first").click();
    }
    return false;
  });

  $("#printDataBtn").on("click", function (e) {
    e.preventDefault();
    if (printButton.length) {
      printButton.trigger("click");
    } else {
      $(".buttons-print:first").click();
    }
    return false;
  });

  // Function to create a base64 logo for PDF
  function createLogoBase64() {
    // This is a simple maroon box with MK text as a placeholder logo
    // In production, you'd use your actual logo
    return "data:image/png;base64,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";
  }

  // Initialize tooltips
  $('[data-toggle="tooltip"]').tooltip();

  // Initialize form validation
  validateForm();

  // Add event listeners
  setupEventListeners();

  // Setup refresh button
  setupRefreshButton();

  // Setup automatic row numbering updates after delete
  $("#deleteConfirmForm").on("submit", function () {
    // After deletion, the table will be reloaded and row numbers updated
    return true;
  });

  // Fix for column alignment issues on resize and orientation change
  $(window).on("resize orientationchange", function () {
    if (inventoryTable) {
      setTimeout(function () {
        inventoryTable.columns.adjust().draw();
      }, 200);
    }
  });

  // Force redraw on tab activation (if using tabs) to fix alignment
  $('a[data-toggle="tab"]').on("shown.bs.tab", function (e) {
    if (inventoryTable) {
      inventoryTable.columns.adjust().draw();
    }
  });
});

// Setup event listeners
function setupEventListeners() {
  // Form submissions
  $("#addItemForm, #updateItemForm, #useItemForm, #addQuantityForm").on(
    "submit",
    function (e) {
      if (!$(this)[0].checkValidity()) {
        e.preventDefault();
        e.stopPropagation();
      }
      $(this).addClass("was-validated");
    }
  );

  // Action buttons with improved touch handling
  $(document).on("click", ".delete-btn", function (e) {
    e.preventDefault();
    const itemId = $(this).data("id");
    const itemName = $(this).data("name");

    $("#deleteItemName").text(itemName);
    $("#deleteItemId").val(itemId);
    $("#deleteConfirmModal").modal("show");
  });

  $(document).on("click", ".use-btn", function (e) {
    e.preventDefault();
    const itemId = $(this).data("id");
    const itemName = $(this).data("name");
    const currentStock = $(this).data("stock");

    $("#useItemId").val(itemId);
    $("#useItemName").text(itemName);
    $("#currentStock").text(currentStock);
    $("#useQuantity").attr("max", currentStock);
    $("#useItemModal").modal("show");
  });

  $(document).on("click", ".add-qty-btn", function (e) {
    e.preventDefault();
    const itemId = $(this).data("id");
    const itemName = $(this).data("name");

    $("#addQtyItemId").val(itemId);
    $("#addQtyItemName").text(itemName);
    $("#addQuantityModal").modal("show");
  });

  $(document).on("click", ".edit-btn", function (e) {
    e.preventDefault();
    const itemId = $(this).data("id");
    const kodeBarang = $(this).data("kode");
    const namaBarang = $(this).data("nama");
    const jumlahBarang = $(this).data("jumlah");
    const satuanBarang = $(this).data("satuan");
    const hargaBeli = $(this).data("harga");
    const statusBarang = $(this).data("status");

    $("#editItemId").val(itemId);
    $("#editKodeBarang").val(kodeBarang);
    $("#editNamaBarang").val(namaBarang);
    $("#editJumlahBarang").val(jumlahBarang);
    $("#editSatuanBarang").val(satuanBarang);
    $("#editHargaBeli").val(hargaBeli);

    if (parseInt(statusBarang) === 1) {
      $("#editStatusAvailable").prop("checked", true);
    } else {
      $("#editStatusNotAvailable").prop("checked", true);
    }

    $("#editItemModal").modal("show");
  });

  // Improved hover states for touch devices
  if ("ontouchstart" in window || navigator.maxTouchPoints > 0) {
    $(".action-buttons .btn")
      .on("touchstart", function () {
        $(this).addClass("active-touch");
      })
      .on("touchend touchcancel", function () {
        var btn = $(this);
        setTimeout(function () {
          btn.removeClass("active-touch");
        }, 150);
      });
  }
}

// Form validation
function validateForm() {
  // Validate use quantity
  $("#useQuantity").on("input", function () {
    const max = parseInt($(this).attr("max"));
    const value = parseInt($(this).val());

    if (value > max) {
      $(this).addClass("is-invalid");
      $("#useSubmitBtn").prop("disabled", true);
      $("#quantityError").text(
        "Jumlah tidak boleh melebihi stok saat ini: " + max
      );
    } else if (value <= 0) {
      $(this).addClass("is-invalid");
      $("#useSubmitBtn").prop("disabled", true);
      $("#quantityError").text("Jumlah harus lebih besar dari 0");
    } else {
      $(this).removeClass("is-invalid").addClass("is-valid");
      $("#useSubmitBtn").prop("disabled", false);
      $("#quantityError").text("");
    }
  });

  // Validate add quantity
  $("#addQuantity").on("input", function () {
    const value = parseInt($(this).val());

    if (value <= 0) {
      $(this).addClass("is-invalid");
      $("#addQtySubmitBtn").prop("disabled", true);
      $("#addQuantityError").text("Jumlah harus lebih besar dari 0");
    } else {
      $(this).removeClass("is-invalid").addClass("is-valid");
      $("#addQtySubmitBtn").prop("disabled", false);
      $("#addQuantityError").text("");
    }
  });

  // Other form validations
  $(".needs-validation").each(function () {
    const form = $(this);
    form.on("submit", function (event) {
      if (form[0].checkValidity() === false) {
        event.preventDefault();
        event.stopPropagation();
      }
      form.addClass("was-validated");
    });
  });
}

// Refresh data functionality
function setupRefreshButton() {
  $("#refreshButton").on("click", function () {
    const btn = $(this);
    btn.html('<i class="fas fa-spinner fa-spin"></i> Memuat...');
    btn.prop("disabled", true);

    window.location.reload();
  });
}

// Initialize fast click for mobile devices
function initFastClick() {
  if ("addEventListener" in document) {
    document.addEventListener(
      "DOMContentLoaded",
      function () {
        // Remove 300ms delay on mobile devices
        FastClick.attach(document.body);
      },
      false
    );
  }
}

// Add FastClick library in footer if it's a touch device
function addFastClickIfNeeded() {
  if ("ontouchstart" in window || navigator.maxTouchPoints > 0) {
    var script = document.createElement("script");
    script.src =
      "https://cdnjs.cloudflare.com/ajax/libs/fastclick/1.0.6/fastclick.min.js";
    document.body.appendChild(script);

    script.onload = function () {
      if (typeof FastClick !== "undefined") {
        initFastClick();
      }
    };
  }
}

// Call at the end of the document ready function
addFastClickIfNeeded();

// Auto-hide alerts after 5 seconds
setTimeout(function () {
  $(".alert").fadeOut("slow");
}, 5000);
