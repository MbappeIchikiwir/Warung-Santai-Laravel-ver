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
            // columns: [{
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
            //     {
            //         dataField: "customerCode"
            //     },
            //     {
            //         dataField: "firstName"
            //     },
            //     {
            //         dataField: "lastname"
            //     },
            //     {
            //         dataField: "groupCustomer"
            //     },
            //     {
            //         dataField: "customerIdentificationType"
            //     },
            //     {
            //         dataField: "customerIdentificationNumber"
            //     },
            //     {
            //         dataField: "familyIdNumber"
            //     },
            //     {
            //         dataField: "cellPhone"
            //     },
            //     {
            //         dataField: "dtCreate"
            //     },
            //     {
            //         dataField: "address1"
            //     },
            //     {
            //         dataField: "address2"
            //     },
            //     {
            //         dataField: "province"
            //     },
            //     {
            //         dataField: "city"
            //     },
            //     {
            //         dataField: "district"
            //     },
            //     {
            //         dataField: "village"
            //     },
            //     {
            //         dataField: "postalCode"
            //     },
            //     {
            //         dataField: "dealerCode"
            //     },
            //     {
            //         dataField: "religion"
            //     },
            //     {
            //         dataField: "birthday"
            //     },
            //     {
            //         dataField: "gender"
            //     },
            //     {
            //         dataField: "source"
            //     },
            //     {
            //         dataField: "column1",
            //         caption: "date"
            //     }
            //     // {
            //     //         dataField: "id",
            //     //         formItem: {
            //     //             visible: false
            //     //         },
            //     //     },
            //     //     {
            //     //         dataField: "name",
            //     //         validationRules: [{
            //     //             type: "required"
            //     //         }]
            //     //     },
            //     //     {
            //     //         dataField: "username",
            //     //         validationRules: [{
            //     //             type: "required"
            //     //         }]
            //     //     },
            //     //     {
            //     //         dataField: "email",
            //     //         validationRules: [{
            //     //             type: "required"
            //     //         }]
            //     //     },
            //     //     {
            //     //         dataField: "password",
            //     //         visible: false,
            //     //         editorOptions: {
            //     //             mode: "password",
            //     //         },
            //     //         validationRules: [{
            //     //             type: "required"
            //     //         }]
            //     //     },
            //     //     {
            //     //         dataField: "role",
            //     //         validationRules: [{
            //     //             type: "required"
            //     //         }]
            //     //     },
            // ],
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
                $(".dx-datagrid-drag-action").css({
                    "text-align": "center"
                });
            },

            summary: {
                totalItems: [{
                    column: "id",
                    summaryType: "count",
                    displayFormat: "total data : {0}"
                }],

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

        $.ajax({
            url: "{{ route('reportcategories') }}",
            type: "get",
            dataType: "json",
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
                        html: data.msg,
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
            const sampaitglValue = $('#sampaitgl').dxDateBox('instance').option('value');
            showLoader();
            $.ajax({
                url: "{{ route('prosescategories') }}",
                type: "POST",
                dataType: "json",
                data: {
                    mulaitgl: mulaitglValue,
                    sampaitgl: sampaitglValue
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
                            html: data.msg,
                            icon: "success",
                            showConfirmButton: false,
                            timer: 1500,
                        });
                    }
                    console.log(data);
                    dataGrid.option('dataSource', data.kategori);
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