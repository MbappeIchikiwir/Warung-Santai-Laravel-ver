<script type="text/javascript">
    const data = <?php echo isset($data) ? json_encode($data) : '""'; ?>;
    const tglPhp = '<?php echo $tgl ?? ""; ?>';

    $(function() {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });


        const dataGrid = $("#dataGrid").dxDataGrid({
            // dataSource: data,
            // keyExpr: "id",
            allowColumnResizing: true,
            showBorders: true,
            columnAutoWidth: true,

            columnFixing: {
                enabled: true
            },
            allowColumnReordering: true,
            columnChooser: {
                enabled: true
            },
            columns: [
                // {
                //         // Kolom nomor urut
                //         caption: "No",
                //         width: 50,
                //         cellTemplate: function(container, options) {
                //             let pageIndex = options.component.pageIndex();
                //             let pageSize = options.component.pageSize();
                //             let absoluteIndex = pageIndex * pageSize + options.rowIndex + 1;
                //             container.text(absoluteIndex);
                //             // var index = options.rowIndex + 1;
                //             // container.append(index);
                //         }
                //     },
                {
                    dataField: "created_at"
                },
                {
                    dataField: "updated_at"
                },
                {
                    dataField: "item_discount",
                    dataType: "number"
                },
                {
                    dataField: "id",
                    dataType: "number"
                },
                {
                    dataField: "uuid"
                },
                {
                    dataField: "gross_sales",
                    alignment: "right",
                    format: {
                        type: 'fixedPoint'
                    },
                    dataType: "number"
                },
                {
                    dataField: "item_name"
                },
                {
                    dataField: "refunded_quantity",
                    dataType: "number"
                },
                {
                    dataField: "item_id"
                },
                {
                    dataField: "sales_type_name"
                },
                {
                    dataField: "tax_amount",
                    alignment: "right",
                    format: {
                        type: 'fixedPoint'
                    },
                    dataType: "number"
                },
                {
                    dataField: "item_variant_name"
                },
                {
                    dataField: "is_deleted"
                },
                {
                    dataField: "track_stock"
                },
                {
                    dataField: "payment_id"
                },
                {
                    dataField: "payment_uuid"
                },
                {
                    dataField: "is_program_item"
                },
                {
                    dataField: "sales_type_id"
                },
                {
                    dataField: "item_variant_id"
                },
                {
                    dataField: "item_price_library",
                    alignment: "right",
                    format: {
                        type: 'fixedPoint'
                    },
                    dataType: "number"
                },
                {
                    dataField: "category_name"
                },
                {
                    dataField: "position",
                    dataType: "number"
                },
                {
                    dataField: "net_sales",
                    alignment: "right",
                    format: {
                        type: 'fixedPoint'
                    },
                    dataType: "number"
                },
                {
                    dataField: "cogs",
                    alignment: "right",
                    format: {
                        type: 'fixedPoint'
                    },
                    dataType: "number"
                },
                {
                    dataField: "sku"
                },
                {
                    dataField: "is_recipe"
                },
                {
                    dataField: "redeem_amount",
                    alignment: "right",
                    format: {
                        type: 'fixedPoint'
                    },
                    dataType: "number"
                },
                {
                    dataField: "quantity",
                    dataType: "number"
                },
                {
                    dataField: "price",
                    alignment: "right",
                    format: {
                        type: 'fixedPoint'
                    },
                    dataType: "number"
                },
                {
                    dataField: "item_price_discount",
                    alignment: "right",
                    format: {
                        type: 'fixedPoint'
                    },
                    dataType: "number"
                },
                {
                    dataField: "item_price_discount_gratuity",
                    alignment: "right",
                    format: {
                        type: 'fixedPoint'
                    },
                    dataType: "number"
                },
                {
                    dataField: "custom_amount",
                    alignment: "right",
                    format: {
                        type: 'fixedPoint'
                    },
                    dataType: "number"
                },
                {
                    dataField: "business_id",
                    dataType: "number"
                },
                {
                    dataField: "item_price",
                    alignment: "right",
                    format: {
                        type: 'fixedPoint'
                    },
                    dataType: "number"
                },
                {
                    dataField: "total_price",
                    alignment: "right",
                    format: {
                        type: 'fixedPoint'
                    },
                    dataType: "number"
                },
                {
                    dataField: "outlet_id",
                    dataType: "number"
                },
                {
                    dataField: "category_id",
                    dataType: "number"
                },
                {
                    dataField: "item_price_quantity",
                    alignment: "right",
                    format: {
                        type: 'fixedPoint'
                    },
                    dataType: "number"
                },
                {
                    dataField: "discount_amount",
                    alignment: "right",
                    format: {
                        type: 'fixedPoint'
                    },
                    dataType: "number"
                },
                {
                    dataField: "gratuity_amount",
                    alignment: "right",
                    format: {
                        type: 'fixedPoint'
                    },
                    dataType: "number"
                }

            ],
            filterRow: {
                visible: true
            },
            searchPanel: {
                visible: true
            },
            groupPanel: {
                visible: true
            },
            selection: {
                mode: "single"
            },
            onSelectionChanged: function(e) {
                e.component.byKey(e.currentSelectedRowKeys[0]).done(datauser => {
                    // console.log(datauser.username)
                    if (datauser) {
                        $("#selected-datauser").text(`Selected datauser: ${datauser.username}`);
                    }
                });
            },

            onCellPrepared: function(e) {
                $(".dx-header-row").css({
                    "height": "50px",
                    "color": "black",
                    "text-align": "center",
                    "background-color": "#F6E1FF", // Change the color as needed
                    "font-weight": "600",
                    // "font-color": "black"
                });
                $(".dx-datagrid-action").css({
                    "text-align": "center"
                });
            },

            summary: {
                totalItems: [{
                        column: "created_at",
                        summaryType: "count",
                        displayFormat: "Total data : {0}"
                    },
                    {
                        column: "item_discount",
                        summaryType: "sum",
                        valueFormat: {
                            type: 'fixedPoint'
                        },
                        displayFormat: "{0}"
                    },
                    {
                        column: "gross_sales",
                        summaryType: "sum",
                        valueFormat: {
                            type: 'fixedPoint'
                        },
                        displayFormat: "{0}"
                    },
                    {
                        column: "refunded_quantity",
                        summaryType: "sum",
                        valueFormat: {
                            type: 'fixedPoint'
                        },
                        displayFormat: "{0}"
                    },
                    {
                        column: "tax_amount",
                        summaryType: "sum",
                        valueFormat: {
                            type: 'fixedPoint'
                        },
                        displayFormat: "{0}"
                    },
                    {
                        column: "item_price_library",
                        summaryType: "sum",
                        valueFormat: {
                            type: 'fixedPoint'
                        },
                        displayFormat: "{0}"
                    },
                    {
                        column: "net_sales",
                        summaryType: "sum",
                        valueFormat: {
                            type: 'fixedPoint'
                        },
                        displayFormat: "{0}"
                    },
                    {
                        column: "cogs",
                        summaryType: "sum",
                        valueFormat: {
                            type: 'fixedPoint'
                        },
                        displayFormat: "{0}"
                    },
                    {
                        column: "redeem_amount",
                        summaryType: "sum",
                        valueFormat: {
                            type: 'fixedPoint'
                        },
                        displayFormat: "{0}"
                    },
                    {
                        column: "quantity",
                        summaryType: "sum",
                        valueFormat: {
                            type: 'fixedPoint'
                        },
                        displayFormat: "{0}"
                    },
                    {
                        column: "price",
                        summaryType: "sum",
                        valueFormat: {
                            type: 'fixedPoint'
                        },
                        displayFormat: "{0}"
                    },
                    {
                        column: "item_price_discount",
                        summaryType: "sum",
                        valueFormat: {
                            type: 'fixedPoint'
                        },
                        displayFormat: "{0}"
                    },
                    {
                        column: "item_price_discount_gratuity",
                        summaryType: "sum",
                        valueFormat: {
                            type: 'fixedPoint'
                        },
                        displayFormat: "{0}"
                    },
                    {
                        column: "custom_amount",
                        summaryType: "sum",
                        valueFormat: {
                            type: 'fixedPoint'
                        },
                        displayFormat: "{0}"
                    },
                    {
                        column: "item_price",
                        summaryType: "sum",
                        valueFormat: {
                            type: 'fixedPoint'
                        },
                        displayFormat: "{0}"
                    },
                    {
                        column: "total_price",
                        summaryType: "sum",
                        valueFormat: {
                            type: 'fixedPoint'
                        },
                        displayFormat: "{0}"
                    },
                    {
                        column: "item_price_quantity",
                        summaryType: "sum",
                        valueFormat: {
                            type: 'fixedPoint'
                        },
                        displayFormat: "{0}"
                    },
                    {
                        column: "discount_amount",
                        summaryType: "sum",
                        valueFormat: {
                            type: 'fixedPoint'
                        },
                        displayFormat: "{0}"
                    },
                    {
                        column: "gratuity_amount",
                        summaryType: "sum",
                        valueFormat: {
                            type: 'fixedPoint'
                        },
                        displayFormat: "{0}"
                    }
                ],

                groupItems: [{
                    summaryType: "count"
                }]
            },
            editing: {
                mode: "popup",
                allowUpdating: false,
                allowDeleting: false,
                allowAdding: false
            },
            toolbar: {
                items: [
                    // "groupPanel",
                    // {
                    //     location: "after",
                    //     widget: "dxButton",
                    //     options: {
                    //         text: "Collapse All",
                    //         width: 136,
                    //         onClick(e) {
                    //             const expanding = e.component.option("text") === "Expand All";
                    //             dataGrid.option("grouping.autoExpandAll", expanding);
                    //             e.component.option("text", expanding ? "Collapse All" : "Expand All");
                    //         },
                    //     },
                    // },
                    {
                        name: "addRowButton",
                        showText: "always"
                    },
                    "exportButton",
                    // "columnChooserButton",
                    "searchPanel",
                    // {
                    //     location: "before",
                    //     template() {
                    //         return $('<div>').addClass('informer').append(
                    //             $('<form>').attr('action', '').attr('method', 'GET').attr('target', '_blank').append( // Menambahkan method dan action ke dalam form
                    //                 $('<table>').append(
                    //                     $('<tr>').append(
                    //                         $('<td>').text('Mulai Tanggal :'),
                    //                         $('<td>').append(
                    //                             $('<div>').addClass('ml-2').append(
                    //                                 $('<div>')
                    //                                 .attr('id', 'tanggalmulai')
                    //                                 .attr('name', 'tanggalmulai')
                    //                                 .dxDateBox({
                    //                                     type: 'date',
                    //                                     width: '130px',
                    //                                     displayFormat: 'dd-MM-yyyy'
                    //                                 })
                    //                             )
                    //                         ),
                    //                         $('<td>').html('&nbsp;&nbsp;&nbsp;'), // Tambahkan spasi dengan HTML entity &nbsp;
                    //                         $('<td>').text('Sampai Tanggal :'),
                    //                         $('<td>').append(
                    //                             $('<div>').addClass('ml-2').append(
                    //                                 $('<div>')
                    //                                 .attr('id', 'tanggalakhir')
                    //                                 .attr('name', 'tanggalakhir')
                    //                                 .dxDateBox({
                    //                                     type: 'date',
                    //                                     width: '130px',
                    //                                     displayFormat: 'dd-MM-yyyy'
                    //                                 })
                    //                             )
                    //                         ),
                    //                         $('<td>').html('&nbsp;&nbsp;&nbsp;'),
                    //                         $('<td>').append(
                    //                             $('<button>').attr('type', 'submit').addClass('btn btn-rounded btn-outline-success ml-2').append(
                    //                                 $('<i>').addClass('fas fa-search')
                    //                             ).append(' Go !')
                    //                         )
                    //                     )
                    //                 )
                    //             )
                    //         )
                    //     }
                    // }
                ]
            },
            export: {
                enabled: true,
                formats: ['xlsx']
            },
            onExporting(e) {
                if (e.format === 'xlsx') {
                    const workbook = new ExcelJS.Workbook();
                    const worksheet = workbook.addWorksheet("Main sheet");
                    DevExpress.excelExporter.exportDataGrid({
                        worksheet: worksheet,
                        component: e.component,
                    }).then(function() {
                        workbook.xlsx.writeBuffer().then(function(buffer) {
                            saveAs(new Blob([buffer], {
                                type: "application/octet-stream"
                            }), "DataGrid.xlsx");
                        });
                    });
                    e.cancel = true;
                }
                // else if (e.format === 'pdf') {
                //     const doc = new jsPDF();
                //     DevExpress.pdfExporter.exportDataGrid({
                //         jsPDFDocument: doc,
                //         component: e.component,
                //     }).then(() => {
                //         doc.save('DataGrid.pdf');
                //     });
                // }
            }
        }).dxDataGrid("instance");


        $("#mulaitgl").dxDateBox({
            type: 'date',
            width: '250px',
            displayFormat: 'dd-MM-yyyy',
            value: tglPhp
        });

        $("#myButton").dxButton({
            text: "Say 'Hello world'",
            onClick: function() {
                Swal.fire("SweetAlert2 is working!");

                // DevExpress.ui.dialog.alert('Hello world!', '', false);
            }
        });

        // $('#mulaitgl_input').dxDateBox('instance').option('value', tglPhp);
        // $('#sampaitgl_input').dxDateBox('instance').option('value', tglPhp);
        // console.log(dataselect);

        // Fungsi untuk menampilkan loader
        function showLoader() {
            $('#preloader').show();
        }

        // Fungsi untuk menyembunyikan loader
        function hideLoader() {
            $('#preloader').hide();
        }



        function submitForm() {
            // console.log("ok");
            const mulaitglValue = $('#mulaitgl').dxDateBox('instance').option('value');
            showLoader();
            $.ajax({
                url: "{{ route('reportchekouts') }}",
                type: "POST",
                dataType: "json",
                data: {
                    tanggalfrweb: mulaitglValue
                },
                success: function(data) {
                    hideLoader();
                    if (data.status == false) {
                        Swal.fire({
                            title: "Error",
                            html: data.message,
                            icon: "error",
                            showConfirmButton: false,
                            timer: 1500,
                        });
                    } else if (data.status == 0) {
                        Swal.fire({
                            title: "Error",
                            html: data.message,
                            icon: "error",
                            showConfirmButton: false,
                            timer: 1500,
                        });
                    } else {
                        Swal.fire({
                            title: "suksess",
                            // html: data.data.message,
                            icon: "success",
                            showConfirmButton: false,
                            timer: 1500,
                        });
                    }
                    // console.log(data);
                    dataGrid.option('dataSource', data);
                },
                error: function(xhr, error, status) {
                    hideLoader();
                    console.error(error + '|' + status);
                },
            });
            // $('#mulaitgl_input').val(mulaitglValue);
            // $('#sampaitgl_input').val(sampaitglValue);

        };
        // document.getElementById('myForm').submit();
        // Mengikat fungsi submitForm() ke klik tombol
        $('#submitButton').click(function() {
            submitForm();
        });
    });
</script>