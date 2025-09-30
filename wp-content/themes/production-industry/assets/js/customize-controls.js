( function( api ) {

	// Extends our custom "production-industry" section.
	api.sectionConstructor['production-industry'] = api.Section.extend( {

		// No events for this type of section.
		attachEvents: function () {},

		// Always make the section active.
		isContextuallyActive: function () {
			return true;
		}
	} );

} )( wp.customize );